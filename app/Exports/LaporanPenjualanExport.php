<?php

namespace App\Exports;

use App\Models\Laporan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanPenjualanExport implements FromCollection, WithHeadings, WithMapping
{
    protected $start;
    protected $end;

    public function __construct($start, $end)
    {
        $this->start = $start;
        $this->end   = $end;
    }

    public function collection()
    {
        return Laporan::with(['game','customer'])
            ->when($this->start, fn($q)=>$q->whereDate('created_at','>=',$this->start))
            ->when($this->end, fn($q)=>$q->whereDate('created_at','<=',$this->end))
            ->orderBy('created_at','desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            '#',
            'Nama Game',
            'Customer',
            'Harga',
            'Tipe',
            'Tanggal',
        ];
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->game->title ?? '-',
            $row->customer->name ?? '-',
            $row->harga,
            $row->is_custom ? 'Permintaan' : 'Standar',
            $row->created_at ? $row->created_at->format('d M Y H:i') : '-',
        ];
    }
}
