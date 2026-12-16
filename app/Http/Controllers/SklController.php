<?php

namespace App\Http\Controllers;

use App\Models\SurveiKepuasanLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class SklController extends Controller
{
    private function ensureTable(): void
    {
        try {
            if (!Schema::hasTable('survei_kepuasan_layanans')) {
                Schema::create('survei_kepuasan_layanans', function (Blueprint $table) {
                    $table->id();
                    $table->string('layanan', 120)->default('Cek Fasilitasi');
                    $table->string('referensi', 255)->nullable();
                    $table->string('aksi', 60)->nullable();
                    $table->smallInteger('rating');
                    $table->text('kritik_saran')->nullable();
                    $table->string('ip_address', 45)->nullable();
                    $table->string('user_agent', 255)->nullable();
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            // Abaikan jika schema tidak bisa diubah runtime
        }
    }

    // PUBLIK: Simpan hasil Survei Kepuasan Layanan
    public function store(Request $request)
    {
        $this->ensureTable();

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'kritik_saran' => 'nullable|string|max:2000',
            'layanan' => 'nullable|string|max:120',
            'referensi' => 'nullable|string|max:255',
            'aksi' => 'nullable|string|max:60',
        ]);

        $record = SurveiKepuasanLayanan::create([
            'layanan' => trim($validated['layanan'] ?? 'Cek Fasilitasi'),
            'referensi' => !empty($validated['referensi']) ? trim($validated['referensi']) : null,
            'aksi' => !empty($validated['aksi']) ? trim($validated['aksi']) : null,
            'rating' => (int) $validated['rating'],
            'kritik_saran' => !empty($validated['kritik_saran']) ? trim($validated['kritik_saran']) : null,
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 250),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih! Penilaian Anda sangat berarti untuk peningkatan layanan IKM JUARA.',
            'id' => $record->id,
        ]);
    }

    // ADMIN DUKUNGAN: Halaman Rekap Survei Kepuasan Layanan (/dukungan/skl)
    public function adminIndex(Request $request)
    {
        $this->ensureTable();

        $baseQuery = $this->buildFilteredQuery($request);

        // Statistik keseluruhan (sesuai filter aktif)
        $totalResponden = (clone $baseQuery)->count();
        $avgRating = $totalResponden > 0 ? round((float) (clone $baseQuery)->avg('rating'), 2) : 0;
        $indeksKepuasan = $totalResponden > 0 ? round(($avgRating / 5) * 100, 1) : 0;

        $mutu = 'Belum Ada Data';
        $mutuColor = 'slate';
        if ($totalResponden > 0) {
            if ($indeksKepuasan >= 88.31) {
                $mutu = 'A — Sangat Baik';
                $mutuColor = 'emerald';
            } elseif ($indeksKepuasan >= 76.61) {
                $mutu = 'B — Baik';
                $mutuColor = 'blue';
            } elseif ($indeksKepuasan >= 65.0) {
                $mutu = 'C — Kurang Baik';
                $mutuColor = 'amber';
            } else {
                $mutu = 'D — Tidak Baik';
                $mutuColor = 'rose';
            }
        }

        $bulanIniCount = SurveiKepuasanLayanan::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        $rawStars = (clone $baseQuery)
            ->select('rating', DB::raw('count(*) as total'))
            ->groupBy('rating')
            ->pluck('total', 'rating');

        $starDistribution = [];
        for ($s = 5; $s >= 1; $s--) {
            $cnt = (int) ($rawStars[$s] ?? 0);
            $starDistribution[$s] = [
                'count' => $cnt,
                'percent' => $totalResponden > 0 ? round(($cnt / $totalResponden) * 100, 1) : 0,
            ];
        }

        $layananList = SurveiKepuasanLayanan::select('layanan')
            ->distinct()
            ->orderBy('layanan')
            ->pluck('layanan');

        $surveys = $baseQuery->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('dukungan.skl', compact(
            'surveys',
            'totalResponden',
            'avgRating',
            'indeksKepuasan',
            'mutu',
            'mutuColor',
            'bulanIniCount',
            'starDistribution',
            'layananList'
        ));
    }

    // ADMIN DUKUNGAN: Export CSV (Excel-friendly)
    public function export(Request $request)
    {
        $this->ensureTable();

        $rows = $this->buildFilteredQuery($request)->orderByDesc('created_at')->get();
        $filename = 'Rekap_SKL_IKM_Juara_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel langsung membaca karakter dengan benar
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['No', 'Tanggal & Waktu', 'Layanan', 'Referensi / Merek', 'Aksi', 'Rating (1-5)', 'Kritik & Saran', 'IP Pengakses']);

            foreach ($rows as $idx => $row) {
                fputcsv($out, [
                    $idx + 1,
                    $row->created_at ? $row->created_at->format('d/m/Y H:i:s') : '-',
                    $row->layanan,
                    $row->referensi ?? '-',
                    $row->aksi ?? '-',
                    $row->rating,
                    $row->kritik_saran ?? '-',
                    $row->ip_address ?? '-',
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ADMIN DUKUNGAN: Hapus data survei (mis. spam)
    public function destroy($id)
    {
        $this->ensureTable();
        $item = SurveiKepuasanLayanan::findOrFail($id);
        $item->delete();

        return redirect()->route('dukungan.skl.index')->with('success', 'Data survei kepuasan berhasil dihapus.');
    }

    private function buildFilteredQuery(Request $request)
    {
        $query = SurveiKepuasanLayanan::query();
        $likeOp = DB::getDriverName() === 'pgsql' ? 'ILIKE' : 'LIKE';

        if ($request->filled('rating')) {
            $query->where('rating', (int) $request->query('rating'));
        }
        if ($request->filled('layanan')) {
            $query->where('layanan', $request->query('layanan'));
        }
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->query('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->query('end_date'));
        }
        if ($request->filled('q')) {
            $q = trim($request->query('q'));
            $query->where(function ($sub) use ($q, $likeOp) {
                $sub->where('kritik_saran', $likeOp, "%{$q}%")
                    ->orWhere('referensi', $likeOp, "%{$q}%")
                    ->orWhere('layanan', $likeOp, "%{$q}%");
            });
        }

        return $query;
    }
}
