<?php

namespace App\Exports;

use App\Models\DatabaseHkiMerek;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class DatabaseHkiExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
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
        $query = DatabaseHkiMerek::query();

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
            'No.',
            'NIK (16 Digit)',
            'NIB (13 Digit)',
            'Nomor Transaksi',
            'Merek',
            'Kelas',
            'Nomor Permohonan',
            'Link File Tanda Daftar',
            'Tipe Permohonan',
            'Status Permohonan Merek',
            'Link File Sertifikat Merek',
        ];
    }

    public function map($row): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $row->nik ?: '-',
            $row->nib ?: '-',
            $row->nomor_transaksi ?: '-',
            $row->merek,
            $row->kelas ?: '-',
            $row->nomor_permohonan ?: '-',
            $row->link_tanda_daftar ?: '-',
            $row->tipe_permohonan ?: 'Merek Dagang',
            $row->status_permohonan_merek ?: '(TM) Didaftar',
            $row->link_sertifikat_merek ?: '-',
        ];
    }
}
