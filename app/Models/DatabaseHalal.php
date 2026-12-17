<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DatabaseHalal extends Model
{
    use HasFactory;

    protected $table = 'database_halals';

    protected $fillable = [
        'nik',
        'nib',
        'no_daftar',
        'nama_pu',
        'merk_dagang',
        'tanggal_daftar',
        'status',
        'tanggal_sertifikat',
        'no_sertifikat',
        'nama_fasilitator',
        'jenis_produk',
        'link_sertifikat_halal',
    ];

    protected $appends = [
        'formatted_tanggal_daftar',
        'formatted_tanggal_sertifikat',
        'iso_tanggal_daftar',
        'iso_tanggal_sertifikat',
        'status_category',
    ];

    public static function classifyStatus(?string $status): string
    {
        $s = mb_strtolower(trim((string) ($status ?: 'Terbit')));

        if (
            str_contains($s, 'ditolak') ||
            str_contains($s, 'batal') ||
            str_contains($s, 'dicabut')
        ) {
            return 'ditolak';
        }

        if (
            !str_contains($s, 'proses') &&
            !str_contains($s, 'belum') &&
            (
                str_contains($s, 'terbit') ||
                str_contains($s, 'sertifikasi') ||
                str_contains($s, 'terdaftar') ||
                str_contains($s, 'disetujui') ||
                str_contains($s, 'selesai')
            )
        ) {
            return 'terbit';
        }

        return 'proses';
    }

    public function getStatusCategoryAttribute(): string
    {
        return self::classifyStatus($this->status);
    }

    public function scopeApplyStatusFilter($query, ?string $category)
    {
        $cat = strtolower(trim((string) $category));
        if ($cat === 'terdaftar') {
            $cat = 'terbit';
        }
        if (!in_array($cat, ['terbit', 'proses', 'ditolak'], true)) {
            return $query;
        }

        $likeOp = \Illuminate\Support\Facades\DB::getDriverName() === 'pgsql' ? 'ILIKE' : 'LIKE';

        if ($cat === 'ditolak') {
            return $query->where(function ($q) use ($likeOp) {
                $q->where('status', $likeOp, '%ditolak%')
                  ->orWhere('status', $likeOp, '%batal%')
                  ->orWhere('status', $likeOp, '%dicabut%');
            });
        }

        if ($cat === 'terbit') {
            return $query->where(function ($q) use ($likeOp) {
                $q->whereNull('status')
                  ->orWhere('status', '=', '')
                  ->orWhere(function ($sub) use ($likeOp) {
                      $sub->where(function ($pos) use ($likeOp) {
                          $pos->where('status', $likeOp, '%terbit%')
                              ->orWhere('status', $likeOp, '%sertifikasi%')
                              ->orWhere('status', $likeOp, '%terdaftar%')
                              ->orWhere('status', $likeOp, '%disetujui%')
                              ->orWhere('status', $likeOp, '%selesai%');
                      })
                      ->where('status', 'NOT ' . $likeOp, '%proses%')
                      ->where('status', 'NOT ' . $likeOp, '%belum%')
                      ->where('status', 'NOT ' . $likeOp, '%ditolak%');
                  });
            });
        }

        return $query->whereNotNull('status')
            ->where('status', '!=', '')
            ->where('status', 'NOT ' . $likeOp, '%ditolak%')
            ->where('status', 'NOT ' . $likeOp, '%batal%')
            ->where('status', 'NOT ' . $likeOp, '%dicabut%')
            ->where(function ($q) use ($likeOp) {
                $q->where('status', $likeOp, '%proses%')
                  ->orWhere('status', $likeOp, '%belum%')
                  ->orWhere(function ($notPub) use ($likeOp) {
                      $notPub->where('status', 'NOT ' . $likeOp, '%terbit%')
                             ->where('status', 'NOT ' . $likeOp, '%sertifikasi%')
                             ->where('status', 'NOT ' . $likeOp, '%terdaftar%')
                             ->where('status', 'NOT ' . $likeOp, '%disetujui%')
                             ->where('status', 'NOT ' . $likeOp, '%selesai%');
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
                $q->where('nama_pu', $likeOp, "%{$token}%")
                  ->orWhere('nik', $likeOp, "%{$token}%")
                  ->orWhere('nib', $likeOp, "%{$token}%")
                  ->orWhere('no_daftar', $likeOp, "%{$token}%")
                  ->orWhere('merk_dagang', $likeOp, "%{$token}%")
                  ->orWhere('no_sertifikat', $likeOp, "%{$token}%")
                  ->orWhere('nama_fasilitator', $likeOp, "%{$token}%")
                  ->orWhere('jenis_produk', $likeOp, "%{$token}%")
                  ->orWhere('status', $likeOp, "%{$token}%")
                  ->orWhere('tanggal_daftar', $likeOp, "%{$token}%")
                  ->orWhere('tanggal_sertifikat', $likeOp, "%{$token}%")
                  ->orWhere('link_sertifikat_halal', $likeOp, "%{$token}%");

                if ($lower === 'proses') {
                    $q->orWhere(fn($sub) => $sub->applyStatusFilter('proses'));
                } elseif (in_array($lower, ['terbit', 'terdaftar', 'sertifikat'], true)) {
                    $q->orWhere(fn($sub) => $sub->applyStatusFilter('terbit'));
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

    public function getFormattedTanggalDaftarAttribute()
    {
        return $this->formatDateDisplay($this->tanggal_daftar);
    }

    public function getFormattedTanggalSertifikatAttribute()
    {
        return $this->formatDateDisplay($this->tanggal_sertifikat);
    }

    public function getIsoTanggalDaftarAttribute()
    {
        return $this->formatDateIso($this->tanggal_daftar);
    }

    public function getIsoTanggalSertifikatAttribute()
    {
        return $this->formatDateIso($this->tanggal_sertifikat);
    }

    private function formatDateDisplay($value)
    {
        if (empty($value) || $value === '-' || $value === 'null') {
            return '-';
        }

        $trimmed = trim((string)$value);

        // 1. Cek angka serial Excel (seperti 46278)
        if (is_numeric($trimmed) && (float)$trimmed > 10000 && (float)$trimmed < 100000) {
            try {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float)$trimmed)->format('d/m/Y');
            } catch (\Exception $e) {}
        }

        // 2. Cek format ISO (seperti: 2025-12-12T06:27:46Z atau 2025-12-12)
        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $trimmed)) {
            try {
                return \Carbon\Carbon::parse($trimmed)->format('d/m/Y');
            } catch (\Exception $e) {}
        }

        // 3. Cek format d/m/Y atau d-m-Y (13/09/2026 atau 13-09-2026)
        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})/', $trimmed, $m)) {
            $day = str_pad($m[1], 2, '0', STR_PAD_LEFT);
            $month = str_pad($m[2], 2, '0', STR_PAD_LEFT);
            $year = $m[3];
            return "{$day}/{$month}/{$year}";
        }

        return $trimmed;
    }

    private function formatDateIso($value)
    {
        if (empty($value) || $value === '-' || $value === 'null') {
            return '';
        }

        $trimmed = trim((string)$value);

        // 1. Cek angka serial Excel (seperti 46278)
        if (is_numeric($trimmed) && (float)$trimmed > 10000 && (float)$trimmed < 100000) {
            try {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float)$trimmed)->format('Y-m-d');
            } catch (\Exception $e) {}
        }

        // 2. Cek format ISO (seperti: 2025-12-12T06:27:46Z)
        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $trimmed)) {
            try {
                return \Carbon\Carbon::parse($trimmed)->format('Y-m-d');
            } catch (\Exception $e) {}
        }

        // 3. Cek format d/m/Y atau d-m-Y (13/09/2026)
        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})/', $trimmed, $m)) {
            $day = str_pad($m[1], 2, '0', STR_PAD_LEFT);
            $month = str_pad($m[2], 2, '0', STR_PAD_LEFT);
            $year = $m[3];
            return "{$year}-{$month}-{$day}";
        }

        return $trimmed;
    }
}
