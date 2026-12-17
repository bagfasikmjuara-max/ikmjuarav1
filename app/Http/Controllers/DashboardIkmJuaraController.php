<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PetaSebaran;
use App\Models\Konsultasi;
use App\Models\UsulanPerubahan;
use App\Models\PelakuUsaha;
use App\Models\DatabaseHkiMerek;
use App\Models\DatabaseHalal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardIkmJuaraController extends Controller
{
    public function index()
    {
        // 1. Statistik Utama dari Database Peta Sebaran Dukungan
        $totalIkm = PetaSebaran::count();
        
        // 2. Distribusi Skala Usaha
        $skalaUsaha = PetaSebaran::select('skala_usaha', DB::raw('count(*) as total'))
            ->whereNotNull('skala_usaha')
            ->where('skala_usaha', '!=', '')
            ->groupBy('skala_usaha')
            ->get();

        // 3. Distribusi per Kecamatan
        $perKecamatan = PetaSebaran::select('kecamatan', DB::raw('count(*) as total'))
            ->whereNotNull('kecamatan')
            ->where('kecamatan', '!=', '')
            ->groupBy('kecamatan')
            ->orderByDesc('total')
            ->get();

        // 4. Legalitas (NIB & NIK)
        $legalitas = [
            'nib' => PetaSebaran::whereNotNull('nib')->where('nib', '!=', '')->count(),
            'nik' => PetaSebaran::whereNotNull('nik')->where('nik', '!=', '')->count(),
            'halal' => 0,
            'bpom' => 0,
            'cppob' => 0,
            'sni' => 0,
        ];

        // 5. Konsultasi
        $totalKonsultasi = Konsultasi::count();
        $konsultasiDijawab = Konsultasi::whereIn('status', ['Sudah Dijawab', 'Selesai'])->count();
        $konsultasiBelum = Konsultasi::where('status', 'Belum Dijawab')->count();

        // 6. IKM Tersertifikasi / Punya Legalitas NIB
        $ikmTersertifikasi = PetaSebaran::whereNotNull('nib')->where('nib', '!=', '')->count();
        $persenTersertifikasi = $totalIkm > 0 ? round(($ikmTersertifikasi / $totalIkm) * 100, 1) : 0;

        // 7. Distribusi Tingkat Risiko
        $tingkatRisiko = PetaSebaran::select('tingkat_risiko', DB::raw('count(*) as total'))
            ->whereNotNull('tingkat_risiko')
            ->where('tingkat_risiko', '!=', '')
            ->groupBy('tingkat_risiko')
            ->get();

        // 8. Distribusi per Kelurahan
        $perKelurahan = PetaSebaran::select('kelurahan', DB::raw('count(*) as total'))
            ->whereNotNull('kelurahan')
            ->where('kelurahan', '!=', '')
            ->groupBy('kelurahan')
            ->orderByDesc('total')
            ->get();

        // 9. Aggregat Dasar
        $totalTenagaKerja = PetaSebaran::sum('tenaga_kerja');
        $totalInvestasi = PetaSebaran::sum('investasi');

        // 10. Jumlah kecamatan unik
        $jumlahKecamatan = PetaSebaran::whereNotNull('kecamatan')
            ->where('kecamatan', '!=', '')
            ->distinct('kecamatan')
            ->count('kecamatan');

        // 11. Kategori Industri (Pangan, Sandang, Kimia, Kriya, Logam)
        $perKategori = PetaSebaran::select('kategori', DB::raw('count(*) as total'))
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->get();

        // 12. SIINas readiness (IKM yang punya NIB)
        $siinasReady = PetaSebaran::whereNotNull('nib')->where('nib', '!=', '')->count();
        $persenSiinas = $totalIkm > 0 ? round(($siinasReady / $totalIkm) * 100, 1) : 0;

        // 13. TNA Pertanyaan List
        \App\Models\TnaPertanyaan::seedDefaults();
        $tnaPertanyaanList = \App\Models\TnaPertanyaan::where('is_active', true)->orderBy('nomor_soal')->get();

        return view('dashboardikmjuara', compact(
            'totalIkm',
            'skalaUsaha',
            'perKecamatan',
            'legalitas',
            'totalKonsultasi',
            'konsultasiDijawab',
            'konsultasiBelum',
            'ikmTersertifikasi',
            'persenTersertifikasi',
            'tingkatRisiko',
            'perKelurahan',
            'totalTenagaKerja',
            'totalInvestasi',
            'jumlahKecamatan',
            'perKategori',
            'siinasReady',
            'persenSiinas',
            'tnaPertanyaanList'
        ));
    }

    public function cariIkm(Request $request)
    {
        $query = trim($request->query('query'));
        $mode = trim($request->query('mode', 'all'));

        if (empty($query)) {
            return response()->json(['success' => false, 'message' => 'Kata kunci penelusuran tidak boleh kosong.']);
        }

        // Cari di PetaSebaran (/dukungan/sebaran)
        $ikmQuery = PetaSebaran::query();

        if ($mode === 'nib') {
            $ikmQuery->where('nib', $query);
        } elseif ($mode === 'nik') {
            $ikmQuery->where('nik', $query);
        } elseif ($mode === 'nama') {
            $ikmQuery->where(function($q) use ($query) {
                $q->where('pemilik', 'like', "%{$query}%")
                  ->orWhere('nama_usaha', 'like', "%{$query}%");
            });
        } else {
            $ikmQuery->where(function($q) use ($query) {
                $q->where('nib', $query)
                  ->orWhere('nik', $query)
                  ->orWhere('pemilik', 'like', "%{$query}%")
                  ->orWhere('nama_usaha', 'like', "%{$query}%");
            });
        }

        $ikm = $ikmQuery->first();

        if (!$ikm) {
            $msg = 'Data pelaku usaha tidak ditemukan pada Database IKM Terintegrasi.';
            if ($mode === 'nib') $msg = 'NIB (' . $query . ') tidak ditemukan pada Database IKM Terintegrasi.';
            if ($mode === 'nik') $msg = 'NIK (' . $query . ') tidak ditemukan pada Database IKM Terintegrasi.';
            if ($mode === 'nama') $msg = 'Pelaku Usaha / Usaha "' . $query . '" tidak ditemukan pada Database IKM Terintegrasi.';

            return response()->json(['success' => false, 'message' => $msg]);
        }

        // Cari usulan perubahan terakhir untuk NIB/NIK ini
        $usulan = UsulanPerubahan::where(function($q) use ($ikm) {
            if (!empty($ikm->nib)) $q->orWhere('nib', $ikm->nib);
            if (!empty($ikm->nik)) $q->orWhere('nik', $ikm->nik);
        })
        ->latest()
        ->first();

        $status_usulan = null;
        $catatan_admin = null;
        if ($usulan) {
            $status_usulan = $usulan->status_usulan;
            $catatan_admin = $usulan->catatan_admin;
        }

        // Ambil riwayat konsultasi untuk NIK/Nama Usaha ini
        $konsultasiList = Konsultasi::with('messages')->where(function($q) use ($ikm) {
            if (!empty($ikm->nik)) {
                $q->orWhere('nik', $ikm->nik);
            }
            if (!empty($ikm->nama_usaha)) {
                $q->orWhere('nama_ikm', $ikm->nama_usaha);
            }
            if (!empty($ikm->pemilik)) {
                $q->orWhere('nama_ikm', $ikm->pemilik);
            }
        })
        ->orderBy('created_at', 'desc')
        ->get();

        // Ambil riwayat TNA Digital untuk NIB/NIK/Nama Usaha ini
        $tnaLatest = \App\Models\TnaDigital::where(function($q) use ($ikm) {
            if (!empty($ikm->id)) $q->orWhere('ikm_id', $ikm->id);
            if (!empty($ikm->nib)) $q->orWhere('nib', $ikm->nib);
            if (!empty($ikm->nik)) $q->orWhere('nik', $ikm->nik);
        })
        ->latest()
        ->first();

        return response()->json([
            'success' => true,
            'data' => $ikm,
            'status_usulan' => $status_usulan,
            'catatan_admin' => $catatan_admin,
            'usulan' => $usulan,
            'konsultasi' => $konsultasiList,
            'tna' => $tnaLatest
        ]);
    }

    public function usulUbahIkm(Request $request)
    {
        $request->validate([
            'peta_sebaran_id' => 'nullable',
            'nib' => 'required|string',
            'nik' => 'required|string',
            'nama_usaha' => 'required|string|max:255',
            'pemilik' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:50',
            'produk' => 'nullable|string|max:255',
            'alamat_jalan' => 'required|string',
            'kecamatan' => 'required|string|max:100',
            'kelurahan' => 'required|string|max:100',
            'kategori' => 'required|string|max:100',
            'skala_usaha' => 'nullable|string|max:100',
            'tingkat_risiko' => 'nullable|string|max:100',
            'kbli' => 'nullable|string|max:20',
            'uraian_kbli' => 'nullable|string',
            'investasi' => 'nullable',
            'tenaga_kerja' => 'nullable',
            'latitude' => 'nullable|string|max:50',
            'longitude' => 'nullable|string|max:50',
            'status_halal' => 'nullable|string|max:100',
            'no_halal' => 'nullable|string|max:100',
            'status_bpom_cppob' => 'nullable|string|max:100',
            'no_bpom_cppob' => 'nullable|string|max:100',
            'status_sni' => 'nullable|string|max:100',
            'no_sni' => 'nullable|string|max:100',
            'status_hki_merek' => 'nullable|string|max:100',
            'no_hki_merek' => 'nullable|string|max:100',
            'nama_merek' => 'nullable|string|max:255',
        ]);

        $petaId = $request->input('peta_sebaran_id');

        // Sanitize numeric fields
        $rawInv = $request->input('investasi');
        $investasi = 0;
        if ($rawInv !== null && $rawInv !== '') {
            $cleanInv = str_replace(',', '.', str_replace('.', '', (string)$rawInv));
            if (!is_numeric($cleanInv)) {
                $cleanInv = preg_replace('/[^0-9.]/', '', (string)$rawInv);
            }
            $investasi = (float)$cleanInv;
        }

        $rawTk = $request->input('tenaga_kerja');
        $tenagaKerja = 1;
        if ($rawTk !== null && $rawTk !== '') {
            $tenagaKerja = (int)preg_replace('/[^0-9]/', '', (string)$rawTk);
        }

        $pelaku = PelakuUsaha::where('nib', $request->nib)->orWhere('nik', $request->nik)->first();
        $actualPelakuId = $pelaku ? $pelaku->id : ($petaId ?: null);

        // Buat usulan baru di UsulanPerubahan
        UsulanPerubahan::create([
            'pelaku_usaha_id' => $actualPelakuId,
            'tipe_usulan' => $petaId ? 'perubahan' : 'baru',
            'nib' => $request->nib,
            'nik' => $request->nik,
            'nama_pemilik' => $request->pemilik,
            'nama_perusahaan' => $request->nama_usaha,
            'no_telp' => $request->no_hp,
            'alamat_usaha' => $request->alamat_jalan,
            'kecamatan' => $request->kecamatan,
            'kelurahan' => $request->kelurahan,
            'skala_usaha' => $request->skala_usaha,
            'jenis_perusahaan' => $request->kategori,
            'tingkat_risiko' => $request->tingkat_risiko,
            'kbli' => $request->kbli,
            'uraian_kbli' => $request->uraian_kbli,
            'investasi' => $investasi,
            'tenaga_kerja' => $tenagaKerja,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'nama_proyek' => $request->produk,
            'status_usulan' => 'pending',
        ]);

        $message = $petaId 
            ? 'Usulan perubahan data profil berhasil dikirim dan sedang dalam tahap antrian verifikasi admin dinas.'
            : 'Pendaftaran pelaku usaha baru berhasil dikirim dan sedang dalam tahap antrian verifikasi admin dinas.';

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    // HALAMAN CEK LEGALITAS MANDIRI IKM
    public function cekMandiri()
    {
        $adminWaNumber = env('ADMIN_WA_NUMBER', '085655480223');
        $adminWaFormatted = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $adminWaNumber));

        return view('dashboard_cek_mandiri', compact(
            'adminWaNumber',
            'adminWaFormatted'
        ));
    }

    // API CEK LEGALITAS MANDIRI REAL-TIME (KETAT: HANYA 13-DIGIT NIB ATAU 16-DIGIT NIK)
    public function apiCekMandiri(Request $request)
    {
        $q = preg_replace('/[^0-9]/', '', trim($request->query('q', '')));

        if (empty($q)) {
            return response()->json([
                'success' => false,
                'message' => 'Kata kunci pencarian kosong.',
                'data' => []
            ]);
        }

        // Keamanan Data Personal: Hanya mencari jika NIB (13 digit) atau NIK (16 digit) tepat & identik
        $len = strlen($q);
        if ($len !== 13 && $len !== 16) {
            return response()->json([
                'success' => false,
                'message' => 'Demi keamanan data personal, masukkan 13 digit NIB atau 16 digit NIK secara lengkap.',
                'data' => []
            ]);
        }

        $results = PetaSebaran::where(function($query) use ($q, $len) {
            if ($len === 13) {
                $query->where('nib', $q);
            } elseif ($len === 16) {
                $query->where('nik', $q);
            }
        })->get();

        $dataFormatted = $results->map(function($ikm) {
            $hasNib = !empty($ikm->nib) && strlen($ikm->nib) >= 10;
            $hasHalal = (!empty($ikm->status_halal) && strcasecmp($ikm->status_halal, 'Ada') === 0) || !empty($ikm->no_halal);
            $hasHki = (!empty($ikm->status_hki_merek) && (strcasecmp($ikm->status_hki_merek, 'Terdaftar') === 0 || strcasecmp($ikm->status_hki_merek, 'Ada') === 0)) || !empty($ikm->no_hki_merek);

            return [
                'id' => $ikm->id,
                'nama_usaha' => $ikm->nama_usaha,
                'pemilik' => $ikm->pemilik,
                'nib' => $ikm->nib ?? '-',
                'nik' => $ikm->nik ?? '-',
                'no_hp' => $ikm->no_hp ?? '-',
                'produk' => $ikm->produk ?? '-',
                'alamat_jalan' => $ikm->alamat_jalan ?? '-',
                'alamat_no' => $ikm->alamat_no ?? '-',
                'kelurahan' => $ikm->kelurahan ?? '-',
                'kecamatan' => $ikm->kecamatan ?? '-',
                'kategori' => $ikm->kategori ?? 'Pangan',
                'skala_usaha' => $ikm->skala_usaha ?? 'Mikro',
                'tingkat_risiko' => $ikm->tingkat_risiko ?? 'Rendah',
                'legalitas' => [
                    'nib' => [
                        'status' => $hasNib ? 'Ada' : 'Belum Memiliki',
                        'value' => $ikm->nib ?? '-',
                        'is_valid' => $hasNib,
                        'link_gdrive' => $ikm->link_gdrive_nib ?? null,
                    ],
                    'halal' => [
                        'status' => $ikm->status_halal ?? ($hasHalal ? 'Ada' : 'Belum Memiliki'),
                        'value' => $ikm->no_halal ?? ($hasHalal ? 'Terdaftar' : 'Belum Ada'),
                        'is_valid' => $hasHalal,
                        'link_gdrive' => $ikm->link_gdrive_halal ?? null,
                    ],
                    'hki' => [
                        'status' => $ikm->status_hki_merek ?? ($hasHki ? 'Terdaftar' : 'Belum Memiliki'),
                        'value' => $ikm->no_hki_merek ?? ($hasHki ? 'Terdaftar' : 'Belum Ada'),
                        'nama_merek' => $ikm->nama_merek ?? $ikm->nama_usaha,
                        'tgl_berakhir' => $ikm->tgl_berakhir_hki ? date('d-m-Y', strtotime($ikm->tgl_berakhir_hki)) : null,
                        'is_valid' => $hasHki,
                        'link_gdrive' => $ikm->link_gdrive_hki_merek ?? null,
                    ]
                ]
            ];
        });

        return response()->json([
            'success' => true,
            'count' => $dataFormatted->count(),
            'data' => $dataFormatted
        ]);
    }

    // HALAMAN CEK FASILITASI HKI MEREK & SERTIFIKAT HALAL (PUBLIK)
    public function cekFasilitasi()
    {
        $adminWaNumber = env('ADMIN_WA_NUMBER', '085655480223');
        $adminWaFormatted = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $adminWaNumber));
        $gasProxyUrl = trim((string) env('GDRIVE_GAS_PROXY_URL', ''));

        return view('dashboard_cek_fasilitasi', compact(
            'adminWaNumber',
            'adminWaFormatted',
            'gasProxyUrl'
        ));
    }

    private function formatPublicHkiItem(DatabaseHkiMerek $item): array
    {
        $tandaDaftarFile = $this->parseDocumentLink($item->link_tanda_daftar);
        $sertifikatFile = $this->parseDocumentLink($item->link_sertifikat_merek);
        $sertifikatFile['proxy_url'] = $sertifikatFile['has_file']
            ? route('api.cek-fasilitasi.pdf-proxy', ['type' => 'hki', 'id' => $item->id])
            : null;

        $statusText = $item->status_permohonan_merek ?: '(TM) Didaftar';

        return [
            'id' => $item->id,
            'nomor_transaksi' => $item->nomor_transaksi ?: '-',
            'nomor_permohonan' => $item->nomor_permohonan ?: '-',
            'nomor_pendaftaran' => $item->nomor_pendaftaran ?: null,
            'tanggal_penerimaan' => $item->tanggal_penerimaan ?: null,
            'tanggal_berakhir' => $item->tanggal_berakhir ?: null,
            'masa_berlaku_info' => $this->formatMasaBerlaku($item->tanggal_berakhir),
            'merek' => $item->merek ?: '-',
            'kelas' => $item->kelas ?: '-',
            'tipe_permohonan' => $item->tipe_permohonan ?: 'Merek Dagang',
            'status_permohonan_merek' => $statusText,
            'status_category' => DatabaseHkiMerek::classifyStatus($statusText),
            'link_tanda_daftar' => $tandaDaftarFile['original_url'],
            'tanda_daftar_file' => $tandaDaftarFile,
            'link_sertifikat_merek' => $sertifikatFile['original_url'],
            'sertifikat_file' => $sertifikatFile,
        ];
    }

    private function formatPublicHalalItem(DatabaseHalal $item): array
    {
        $sertifikatFile = $this->parseDocumentLink($item->link_sertifikat_halal);
        $sertifikatFile['proxy_url'] = $sertifikatFile['has_file']
            ? route('api.cek-fasilitasi.pdf-proxy', ['type' => 'halal', 'id' => $item->id])
            : null;

        $statusText = $item->status ?: 'Terbit';

        return [
            'id' => $item->id,
            'no_daftar' => $item->no_daftar ?: '-',
            'no_sertifikat' => $item->no_sertifikat ?: '-',
            'nama_pu' => $item->nama_pu ?: '-',
            'merk_dagang' => $item->merk_dagang ?: '-',
            'jenis_produk' => $item->jenis_produk ?: '-',
            'tanggal_daftar' => $item->formatted_tanggal_daftar ?: '-',
            'tanggal_sertifikat' => $item->formatted_tanggal_sertifikat ?: '-',
            'status' => $statusText,
            'status_category' => DatabaseHalal::classifyStatus($statusText),
            'nama_fasilitator' => $item->nama_fasilitator ?: '-',
            'link_sertifikat_halal' => $sertifikatFile['original_url'],
            'sertifikat_file' => $sertifikatFile,
        ];
    }

    // API PENCARIAN FASILITASI HKI MEREK & SERTIFIKAT HALAL
    public function apiCekFasilitasi(Request $request)
    {
        $type = strtolower(trim($request->query('type', 'hki')));
        $q = trim($request->query('q', ''));

        if ($q === '' || mb_strlen($q) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Masukkan minimal 2 karakter kata kunci pencarian terlebih dahulu.',
                'data' => []
            ]);
        }

        $likeOp = DB::getDriverName() === 'pgsql' ? 'ILIKE' : 'LIKE';
        $tokens = preg_split('/\s+/u', $q, -1, PREG_SPLIT_NO_EMPTY) ?: [$q];

        if ($type === 'halal') {
            $halalQuery = DatabaseHalal::query();
            foreach ($tokens as $token) {
                $lower = mb_strtolower($token);
                $halalQuery->where(function ($query) use ($token, $lower, $likeOp) {
                    $query->where('no_daftar', $likeOp, "%{$token}%")
                        ->orWhere('no_sertifikat', $likeOp, "%{$token}%")
                        ->orWhere('nama_pu', $likeOp, "%{$token}%")
                        ->orWhere('merk_dagang', $likeOp, "%{$token}%")
                        ->orWhere('jenis_produk', $likeOp, "%{$token}%")
                        ->orWhere('status', $likeOp, "%{$token}%");

                    if ($lower === 'proses') {
                        $query->orWhere(fn($sub) => $sub->applyStatusFilter('proses'));
                    } elseif (in_array($lower, ['terbit', 'terdaftar'], true)) {
                        $query->orWhere(fn($sub) => $sub->applyStatusFilter('terbit'));
                    } elseif ($lower === 'ditolak') {
                        $query->orWhere(fn($sub) => $sub->applyStatusFilter('ditolak'));
                    }
                });
            }

            $results = $halalQuery->orderNewestFirst()->limit(30)->get();
            $formatted = $results->map(fn($item) => $this->formatPublicHalalItem($item));

            return response()->json([
                'success' => true,
                'type' => 'halal',
                'count' => $formatted->count(),
                'data' => $formatted,
            ]);
        }

        // Pastikan kolom metadata masa berlaku tersedia (auto-schema guard)
        $this->ensureHkiValidityColumns();

        // Default: HKI Merek
        $hkiQuery = DatabaseHkiMerek::query();
        foreach ($tokens as $token) {
            $lower = mb_strtolower($token);
            $hkiQuery->where(function ($query) use ($token, $lower, $likeOp) {
                $query->where('nomor_transaksi', $likeOp, "%{$token}%")
                    ->orWhere('nomor_permohonan', $likeOp, "%{$token}%")
                    ->orWhere('nomor_pendaftaran', $likeOp, "%{$token}%")
                    ->orWhere('merek', $likeOp, "%{$token}%")
                    ->orWhere('kelas', $likeOp, "%{$token}%")
                    ->orWhere('tipe_permohonan', $likeOp, "%{$token}%")
                    ->orWhere('status_permohonan_merek', $likeOp, "%{$token}%");

                if ($lower === 'proses') {
                    $query->orWhere(fn($sub) => $sub->applyStatusFilter('proses'));
                } elseif (in_array($lower, ['terdaftar', 'didaftar', 'terbit'], true)) {
                    $query->orWhere(fn($sub) => $sub->applyStatusFilter('terdaftar'));
                } elseif ($lower === 'ditolak') {
                    $query->orWhere(fn($sub) => $sub->applyStatusFilter('ditolak'));
                }
            });
        }

        $results = $hkiQuery->orderNewestFirst()->limit(30)->get();
        $formatted = $results->map(fn($item) => $this->formatPublicHkiItem($item));

        return response()->json([
            'success' => true,
            'type' => 'hki',
            'count' => $formatted->count(),
            'data' => $formatted,
        ]);
    }

    // PROXY PDF GOOGLE DRIVE AMAN UNTUK PDF.JS VIEWER & PEMBACAAN OTOMATIS
    public function apiCekFasilitasiPdfProxy(Request $request)
    {
        $type = strtolower(trim($request->query('type', 'hki')));
        $id = (int) $request->query('id', 0);

        if ($id <= 0 || !in_array($type, ['hki', 'halal'], true)) {
            return response()->json(['error' => 'Parameter tidak valid.'], 400);
        }

        $record = $type === 'halal'
            ? DatabaseHalal::find($id)
            : DatabaseHkiMerek::find($id);

        if (!$record) {
            return response()->json(['error' => 'Data tidak ditemukan.'], 404);
        }

        $rawUrl = $type === 'halal' ? $record->link_sertifikat_halal : $record->link_sertifikat_merek;
        $parsed = $this->parseDocumentLink($rawUrl);

        if (!$parsed['has_file']) {
            return response()->json(['error' => 'Berkas sertifikat tidak tersedia.'], 404);
        }

        $cacheDir = storage_path('app/private/cert_cache');
        if (!is_dir($cacheDir)) {
            @mkdir($cacheDir, 0755, true);
        }
        $cacheFile = $cacheDir . DIRECTORY_SEPARATOR . $type . '_' . $id . '_' . md5($parsed['original_url']) . '.pdf';
        $maxFileBytes = 15 * 1024 * 1024; // Maksimal 15 MB agar hemat RAM hosting

        // Gunakan cache lokal jika masih ada dan berumur < 7 hari (+ dukungan ETag / 304 Not Modified)
        if (file_exists($cacheFile) && filesize($cacheFile) > 512 && (time() - filemtime($cacheFile)) < 604800) {
            $etag = '"' . md5(filemtime($cacheFile) . '-' . filesize($cacheFile)) . '"';
            if ($request->headers->get('If-None-Match') === $etag) {
                return response('', 304, [
                    'ETag' => $etag,
                    'Cache-Control' => 'public, max-age=86400',
                ]);
            }

            return response()->file($cacheFile, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="sertifikat-' . $type . '-' . $id . '.pdf"',
                'Cache-Control' => 'public, max-age=86400',
                'ETag' => $etag,
            ]);
        }

        // Auto-cleanup berkala (hapus file cache lebih dari 30 hari agar storage hosting tetap lega)
        if (mt_rand(1, 20) === 1) {
            foreach (glob($cacheDir . DIRECTORY_SEPARATOR . '*.pdf') ?: [] as $oldFile) {
                if (is_file($oldFile) && (time() - filemtime($oldFile)) > 2592000) {
                    @unlink($oldFile);
                }
            }
        }

        $candidateUrls = [];
        if ($parsed['is_gdrive'] && $parsed['file_id']) {
            $fid = $parsed['file_id'];
            $candidateUrls[] = "https://drive.google.com/uc?export=download&id={$fid}";
            $candidateUrls[] = "https://drive.usercontent.google.com/download?id={$fid}&export=download&confirm=t";
        } else {
            $candidateUrls[] = $parsed['download_url'];
        }

        $pdfBinary = null;
        $attempts = [];
        $curlOptions = [];
        if (defined('CURLOPT_IPRESOLVE') && defined('CURL_IPRESOLVE_V4')) {
            $curlOptions[CURLOPT_IPRESOLVE] = CURL_IPRESOLVE_V4;
        }

        foreach ($candidateUrls as $url) {
            try {
                $cookieJar = new \GuzzleHttp\Cookie\CookieJar();
                $response = Http::connectTimeout(5)
                    ->timeout(15)
                    ->withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
                        'Accept' => 'application/pdf,application/octet-stream,*/*;q=0.8',
                    ])
                    ->withOptions([
                        'allow_redirects' => ['max' => 8],
                        'cookies' => $cookieJar,
                        'verify' => false,
                        'curl' => $curlOptions,
                    ])
                    ->get($url);

                $status = $response->status();
                $ct = $response->header('Content-Type') ?: '';
                $body = $response->body();

                if ($response->successful()) {
                    if (strlen($body) > $maxFileBytes) {
                        return response()->json([
                            'error' => 'Ukuran file melebihi batas 15 MB untuk pratinjau langsung.',
                        ], 413);
                    }
                    if (str_contains(substr($body, 0, 1024), '%PDF-')) {
                        $pdfBinary = $body;
                        break;
                    }

                    // Tangani halaman konfirmasi unduhan Google Drive (confirm + uuid)
                    if (str_contains($ct, 'text/html') && preg_match('/name="confirm" value="([^"]+)"/', $body, $cm)) {
                        $confirmVal = $cm[1];
                        $uuidVal = preg_match('/name="uuid" value="([^"]+)"/', $body, $um) ? $um[1] : null;
                        $confirmUrl = "https://drive.usercontent.google.com/download?id={$parsed['file_id']}&export=download&confirm={$confirmVal}" . ($uuidVal ? "&uuid={$uuidVal}" : '');

                        $confirmResp = Http::connectTimeout(5)
                            ->timeout(15)
                            ->withHeaders([
                                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
                            ])
                            ->withOptions([
                                'allow_redirects' => ['max' => 8],
                                'cookies' => $cookieJar,
                                'verify' => false,
                                'curl' => $curlOptions,
                            ])
                            ->get($confirmUrl);

                        if ($confirmResp->successful() && str_contains(substr($confirmResp->body(), 0, 1024), '%PDF-')) {
                            $pdfBinary = $confirmResp->body();
                            break;
                        }
                    }
                }

                $attempts[] = [
                    'host' => parse_url($url, PHP_URL_HOST),
                    'status' => $status,
                    'content_type' => $ct,
                    'bytes' => strlen($body),
                ];
            } catch (\Throwable $e) {
                $attempts[] = [
                    'host' => parse_url($url, PHP_URL_HOST),
                    'error' => $e->getMessage(),
                ];
                continue;
            }
        }

        if (!$pdfBinary) {
            return response()->json([
                'error' => 'Berkas bukan PDF langsung atau memerlukan akses Google Drive.',
                'attempts' => $attempts,
            ], 415);
        }

        @file_put_contents($cacheFile, $pdfBinary);
        $etag = '"' . md5(strlen($pdfBinary) . '-' . md5($parsed['original_url'])) . '"';

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="sertifikat-' . $type . '-' . $id . '.pdf"',
            'Cache-Control' => 'public, max-age=86400',
            'ETag' => $etag,
        ]);
    }

    // SIMPAN METADATA MASA BERLAKU HASIL PEMBACAAN OTOMATIS DOKUMEN PDF
    public function apiCekFasilitasiSaveMetadata(Request $request)
    {
        $this->ensureHkiValidityColumns();

        $validated = $request->validate([
            'id' => 'required|integer|exists:database_hki_mereks,id',
            'tanggal_berakhir' => 'nullable|date_format:Y-m-d',
            'tanggal_penerimaan' => 'nullable|string|max:100',
            'nomor_pendaftaran' => 'nullable|string|max:100',
        ]);

        if (empty($validated['tanggal_berakhir']) && empty($validated['nomor_pendaftaran'])) {
            return response()->json(['success' => false, 'message' => 'Tidak ada metadata yang disimpan.'], 422);
        }

        $record = DatabaseHkiMerek::findOrFail($validated['id']);
        if (!empty($validated['tanggal_berakhir'])) {
            $record->tanggal_berakhir = $validated['tanggal_berakhir'];
        }
        if (!empty($validated['tanggal_penerimaan'])) {
            $record->tanggal_penerimaan = trim($validated['tanggal_penerimaan']);
        }
        if (!empty($validated['nomor_pendaftaran'])) {
            $record->nomor_pendaftaran = strtoupper(preg_replace('/\s+/', '', trim($validated['nomor_pendaftaran'])));
        }
        $record->save();

        return response()->json([
            'success' => true,
            'tanggal_berakhir' => $record->tanggal_berakhir,
            'tanggal_penerimaan' => $record->tanggal_penerimaan,
            'nomor_pendaftaran' => $record->nomor_pendaftaran,
            'masa_berlaku_info' => $this->formatMasaBerlaku($record->tanggal_berakhir),
        ]);
    }

    // CADANGAN GEMINI AI VISION UNTUK SERTIFIKAT HASIL SCAN GAMBAR (OPSIONAL JIKA GEMINI_API_KEY TERPASANG)
    public function apiCekFasilitasiAnalyzeAi(Request $request)
    {
        $apiKey = env('GEMINI_API_KEY');
        if (empty($apiKey)) {
            return response()->json([
                'success' => false,
                'message' => 'GEMINI_API_KEY belum dikonfigurasi untuk pembacaan dokumen hasil scan.',
            ]);
        }

        $validated = $request->validate([
            'id' => 'required|integer|exists:database_hki_mereks,id',
            'image_base64' => 'required|string',
        ]);

        $cleanBase64 = preg_replace('/^data:image\/\w+;base64,/', '', $validated['image_base64']);

        $prompt = 'Baca gambar Sertifikat Merek DJKI Indonesia ini. Ekstrak 3 informasi dalam format JSON murni tanpa markdown: '
            . '{"nomor_pendaftaran": "contoh IDM001427255 atau null", '
            . '"tanggal_penerimaan": "contoh 12 Juli 2025 atau null", '
            . '"tanggal_berakhir": "format YYYY-MM-DD (tanggal berakhir masa perlindungan 10 tahun, misal 2035-07-12) atau null"}.';

        try {
            $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}";
            $response = Http::timeout(25)->post($endpoint, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                            [
                                'inline_data' => [
                                    'mime_type' => 'image/jpeg',
                                    'data' => $cleanBase64,
                                ],
                            ],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'temperature' => 0.1,
                ],
            ]);

            if (!$response->successful()) {
                return response()->json(['success' => false, 'message' => 'Gagal menghubungi layanan AI.']);
            }

            $text = data_get($response->json(), 'candidates.0.content.parts.0.text', '');
            $parsed = json_decode($text, true);

            if (!is_array($parsed) || empty($parsed['tanggal_berakhir']) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $parsed['tanggal_berakhir'])) {
                return response()->json(['success' => false, 'message' => 'Tanggal masa berlaku tidak terdeteksi oleh AI.']);
            }

            $this->ensureHkiValidityColumns();
            $record = DatabaseHkiMerek::findOrFail($validated['id']);
            $record->tanggal_berakhir = $parsed['tanggal_berakhir'];
            if (!empty($parsed['tanggal_penerimaan'])) {
                $record->tanggal_penerimaan = trim($parsed['tanggal_penerimaan']);
            }
            if (!empty($parsed['nomor_pendaftaran'])) {
                $record->nomor_pendaftaran = trim($parsed['nomor_pendaftaran']);
            }
            $record->save();

            return response()->json([
                'success' => true,
                'source' => 'gemini_ai',
                'tanggal_berakhir' => $record->tanggal_berakhir,
                'tanggal_penerimaan' => $record->tanggal_penerimaan,
                'nomor_pendaftaran' => $record->nomor_pendaftaran,
                'masa_berlaku_info' => $this->formatMasaBerlaku($record->tanggal_berakhir),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat analisis AI.']);
        }
    }

    private function ensureHkiValidityColumns(): void
    {
        try {
            if (Schema::hasTable('database_hki_mereks') && !Schema::hasColumn('database_hki_mereks', 'tanggal_berakhir')) {
                Schema::table('database_hki_mereks', function ($table) {
                    if (!Schema::hasColumn('database_hki_mereks', 'nomor_pendaftaran')) {
                        $table->string('nomor_pendaftaran')->nullable();
                    }
                    if (!Schema::hasColumn('database_hki_mereks', 'tanggal_penerimaan')) {
                        $table->string('tanggal_penerimaan')->nullable();
                    }
                    if (!Schema::hasColumn('database_hki_mereks', 'tanggal_berakhir')) {
                        $table->date('tanggal_berakhir')->nullable();
                    }
                });
            }
        } catch (\Throwable $e) {
            // Abaikan jika schema tidak bisa diubah runtime
        }
    }

    private function formatMasaBerlaku(?string $tanggalBerakhir): ?array
    {
        if (empty($tanggalBerakhir)) {
            return null;
        }

        try {
            $expiry = Carbon::parse($tanggalBerakhir)->startOfDay();
            $today = Carbon::now()->startOfDay();

            $bulanIndo = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
            ];
            $formattedDate = $expiry->day . ' ' . $bulanIndo[$expiry->month] . ' ' . $expiry->year;

            if ($expiry->lt($today)) {
                $diff = $expiry->diff($today);
                $parts = [];
                if ($diff->y > 0) $parts[] = $diff->y . ' Tahun';
                if ($diff->m > 0) $parts[] = $diff->m . ' Bulan';
                if (empty($parts)) $parts[] = $diff->d . ' Hari';

                return [
                    'iso_date' => $expiry->format('Y-m-d'),
                    'formatted_date' => $formattedDate,
                    'status' => 'Kadaluarsa',
                    'status_code' => 'expired',
                    'remaining_text' => 'Berakhir ' . implode(' ', $parts) . ' yang lalu',
                ];
            }

            $diff = $today->diff($expiry);
            $parts = [];
            if ($diff->y > 0) $parts[] = $diff->y . ' Tahun';
            if ($diff->m > 0) $parts[] = $diff->m . ' Bulan';
            if ($diff->y === 0 && $diff->d > 0) $parts[] = $diff->d . ' Hari';
            if (empty($parts)) $parts[] = 'Hari Ini';

            $isExpiringSoon = $today->diffInDays($expiry) <= 180;

            return [
                'iso_date' => $expiry->format('Y-m-d'),
                'formatted_date' => $formattedDate,
                'status' => $isExpiringSoon ? 'Segera Perpanjang' : 'Aktif',
                'status_code' => $isExpiringSoon ? 'warning' : 'active',
                'remaining_text' => 'Sisa ' . implode(' ', $parts),
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    // Helper: Konversi tautan Google Drive menjadi URL Pratinjau (Embed) & Unduh Langsung
    private function parseDocumentLink(?string $url): array
    {
        $cleanUrl = trim((string) $url);
        if ($cleanUrl === '' || $cleanUrl === '-' || strtolower($cleanUrl) === 'null') {
            return [
                'has_file' => false,
                'original_url' => null,
                'is_gdrive' => false,
                'file_id' => null,
                'preview_url' => null,
                'download_url' => null,
            ];
        }

        $isGdrive = str_contains($cleanUrl, 'drive.google.com') || str_contains($cleanUrl, 'docs.google.com');
        $fileId = null;

        if ($isGdrive) {
            if (preg_match('/\/file\/d\/([a-zA-Z0-9_-]+)/', $cleanUrl, $m)) {
                $fileId = $m[1];
            } elseif (preg_match('/\/d\/([a-zA-Z0-9_-]+)/', $cleanUrl, $m)) {
                $fileId = $m[1];
            } elseif (preg_match('/[?&]id=([a-zA-Z0-9_-]+)/', $cleanUrl, $m)) {
                $fileId = $m[1];
            }
        }

        if ($isGdrive && $fileId) {
            return [
                'has_file' => true,
                'original_url' => $cleanUrl,
                'is_gdrive' => true,
                'file_id' => $fileId,
                'preview_url' => "https://drive.google.com/file/d/{$fileId}/preview",
                'download_url' => "https://drive.google.com/uc?export=download&id={$fileId}",
            ];
        }

        return [
            'has_file' => true,
            'original_url' => $cleanUrl,
            'is_gdrive' => false,
            'file_id' => null,
            'preview_url' => $cleanUrl,
            'download_url' => $cleanUrl,
        ];
    }
}
