<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DatabaseHkiMerek extends Model
{
    use HasFactory;

    protected $table = 'database_hki_mereks';

    protected $fillable = [
        'nik',
        'nib',
        'nomor_transaksi',
        'merek',
        'kelas',
        'nomor_permohonan',
        'nomor_pendaftaran',
        'tanggal_penerimaan',
        'tanggal_berakhir',
        'link_tanda_daftar',
        'tipe_permohonan',
        'status_permohonan_merek',
        'link_sertifikat_merek',
    ];

    public static function classifyStatus(?string $status): string
    {
        $s = mb_strtolower(trim((string) ($status ?: '(TM) Didaftar')));

        if (
            str_contains($s, 'ditolak') ||
            str_contains($s, 'ditarik') ||
            str_contains($s, 'dihapus') ||
            str_contains($s, 'batal') ||
            str_contains($s, 'gugur')
        ) {
            return 'ditolak';
        }

        if (
            !str_contains($s, 'untuk didaftar') &&
            !str_contains($s, 'proses') &&
            !str_contains($s, 'belum') &&
            (
                str_contains($s, 'didaftar') ||
                str_contains($s, 'terdaftar') ||
                str_contains($s, 'terbit') ||
                str_contains($s, 'sertifikasi') ||
                str_contains($s, 'disetujui') ||
                str_contains($s, 'selesai')
            )
        ) {
            return 'terdaftar';
        }

        return 'proses';
    }

    public function getStatusCategoryAttribute(): string
    {
        return self::classifyStatus($this->status_permohonan_merek);
    }

    public function scopeApplyStatusFilter($query, ?string $category)
    {
        $cat = strtolower(trim((string) $category));
        if (!in_array($cat, ['terdaftar', 'proses', 'ditolak'], true)) {
            return $query;
        }

        $likeOp = \Illuminate\Support\Facades\DB::getDriverName() === 'pgsql' ? 'ILIKE' : 'LIKE';

        if ($cat === 'ditolak') {
            return $query->where(function ($q) use ($likeOp) {
                $q->where('status_permohonan_merek', $likeOp, '%ditolak%')
                  ->orWhere('status_permohonan_merek', $likeOp, '%ditarik%')
                  ->orWhere('status_permohonan_merek', $likeOp, '%dihapus%')
                  ->orWhere('status_permohonan_merek', $likeOp, '%batal%')
                  ->orWhere('status_permohonan_merek', $likeOp, '%gugur%');
            });
        }

        if ($cat === 'terdaftar') {
            return $query->where(function ($q) use ($likeOp) {
                $q->whereNull('status_permohonan_merek')
                  ->orWhere('status_permohonan_merek', '=', '')
                  ->orWhere(function ($sub) use ($likeOp) {
                      $sub->where(function ($pos) use ($likeOp) {
                          $pos->where('status_permohonan_merek', $likeOp, '%didaftar%')
                              ->orWhere('status_permohonan_merek', $likeOp, '%terdaftar%')
                              ->orWhere('status_permohonan_merek', $likeOp, '%terbit%')
                              ->orWhere('status_permohonan_merek', $likeOp, '%sertifikasi%')
                              ->orWhere('status_permohonan_merek', $likeOp, '%disetujui%')
                              ->orWhere('status_permohonan_merek', $likeOp, '%selesai%');
                      })
                      ->where('status_permohonan_merek', 'NOT ' . $likeOp, '%untuk didaftar%')
                      ->where('status_permohonan_merek', 'NOT ' . $likeOp, '%proses%')
                      ->where('status_permohonan_merek', 'NOT ' . $likeOp, '%belum%')
                      ->where('status_permohonan_merek', 'NOT ' . $likeOp, '%ditolak%');
                  });
            });
        }

        // 'proses': bukan 'ditolak' dan bukan 'terdaftar'
        return $query->whereNotNull('status_permohonan_merek')
            ->where('status_permohonan_merek', '!=', '')
            ->where('status_permohonan_merek', 'NOT ' . $likeOp, '%ditolak%')
            ->where('status_permohonan_merek', 'NOT ' . $likeOp, '%ditarik%')
            ->where('status_permohonan_merek', 'NOT ' . $likeOp, '%dihapus%')
            ->where('status_permohonan_merek', 'NOT ' . $likeOp, '%batal%')
            ->where('status_permohonan_merek', 'NOT ' . $likeOp, '%gugur%')
            ->where(function ($q) use ($likeOp) {
                $q->where('status_permohonan_merek', $likeOp, '%untuk didaftar%')
                  ->orWhere('status_permohonan_merek', $likeOp, '%proses%')
                  ->orWhere('status_permohonan_merek', $likeOp, '%belum%')
                  ->orWhere(function ($notReg) use ($likeOp) {
                      $notReg->where('status_permohonan_merek', 'NOT ' . $likeOp, '%didaftar%')
                             ->where('status_permohonan_merek', 'NOT ' . $likeOp, '%terdaftar%')
                             ->where('status_permohonan_merek', 'NOT ' . $likeOp, '%terbit%')
                             ->where('status_permohonan_merek', 'NOT ' . $likeOp, '%sertifikasi%')
                             ->where('status_permohonan_merek', 'NOT ' . $likeOp, '%disetujui%')
                             ->where('status_permohonan_merek', 'NOT ' . $likeOp, '%selesai%');
                  });
            });
    }

    public function scopeApplySearch($query, ?string $search)
    {
        $trimmed = trim((string) $search);
        if ($trimmed === '') {
            return $query;
        }

        $likeOp = \Illuminate\Support\Facades\DB::getDriverName() === 'pgsql' ? 'ILIKE' : 'LIKE';
        $tokens = preg_split('/\s+/u', $trimmed, -1, PREG_SPLIT_NO_EMPTY) ?: [$trimmed];

        foreach ($tokens as $token) {
            $lower = mb_strtolower($token);
            $query->where(function ($q) use ($token, $lower, $likeOp) {
                $q->where('merek', $likeOp, "%{$token}%")
                  ->orWhere('nik', $likeOp, "%{$token}%")
                  ->orWhere('nib', $likeOp, "%{$token}%")
                  ->orWhere('nomor_transaksi', $likeOp, "%{$token}%")
                  ->orWhere('nomor_permohonan', $likeOp, "%{$token}%")
                  ->orWhere('nomor_pendaftaran', $likeOp, "%{$token}%")
                  ->orWhere('kelas', $likeOp, "%{$token}%")
                  ->orWhere('tipe_permohonan', $likeOp, "%{$token}%")
                  ->orWhere('status_permohonan_merek', $likeOp, "%{$token}%")
                  ->orWhere('tanggal_penerimaan', $likeOp, "%{$token}%")
                  ->orWhere('link_tanda_daftar', $likeOp, "%{$token}%")
                  ->orWhere('link_sertifikat_merek', $likeOp, "%{$token}%");

                if ($lower === 'proses') {
                    $q->orWhere(fn($sub) => $sub->applyStatusFilter('proses'));
                } elseif (in_array($lower, ['terdaftar', 'didaftar', 'terbit'], true)) {
                    $q->orWhere(fn($sub) => $sub->applyStatusFilter('terdaftar'));
                } elseif ($lower === 'ditolak') {
                    $q->orWhere(fn($sub) => $sub->applyStatusFilter('ditolak'));
                }
            });
        }

        return $query;
    }

    public function scopeOrderNewestFirst($query)
    {
        return $query->orderByDesc('created_at')->orderByDesc('id');
    }
}
