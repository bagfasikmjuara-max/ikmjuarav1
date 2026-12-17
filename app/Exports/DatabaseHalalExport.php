<?php

namespace App\Exports;

use App\Models\DatabaseHalal;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class DatabaseHalalExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $search;
    protected $statusFilter;
    protected $ids;
    protected $rowNumber = 0;

    public function __construct($search = null, $statusFilter = null, array $ids = [])
    {
        $this->search = $search;
        $this->statusFilter = $statusFilter;
        $this->ids = array_values(array_filter(array_map('intval', $ids)));
    }

    public function collection()
    {
        $query = DatabaseHalal::query();

        if (!empty($this->ids)) {
            $query->whereIn('id', $this->ids);
        } else {
            $query->applySearch($this->search)->applyStatusFilter($this->statusFilter);
        }

        return $query->orderNewestFirst()->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'NIK (16 Digit)',
            'NIB (13 Digit)',
            'No Daftar',
            'Nama PU',
            'Merk Dagang',
            'Tanggal Daftar',
            'Status',
            'Tanggal Sertifikat',
            'No Sertifikat',
            'Nama Fasilitator',
            'Jenis Produk',
            'Link Sertifikat Halal',
        ];
    }

    public function map($row): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $row->nik ?: '-',
            $row->nib ?: '-',
            $row->no_daftar ?: '-',
            $row->nama_pu,
            $row->merk_dagang ?: '-',
            $row->tanggal_daftar ?: '-',
            $row->status ?: 'Terbit',
            $row->tanggal_sertifikat ?: '-',
            $row->no_sertifikat ?: '-',
            $row->nama_fasilitator ?: '-',
            $row->jenis_produk ?: '-',
            $row->link_sertifikat_halal ?: '-',
        ];
    }
}
