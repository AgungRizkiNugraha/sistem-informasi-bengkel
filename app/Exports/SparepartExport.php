<?php

namespace App\Exports;

use App\Models\Sparepart;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SparepartExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Sparepart::with(['kategori', 'supplier', 'satuan'])
            ->get()
            ->map(function ($sparepart) {
                return [
                    'Kode Sparepart' => $sparepart->kode_sparepart,
                    'Nama Sparepart' => $sparepart->nama_sparepart,
                    'Kategori' => $sparepart->kategori->nama_kategori ?? '',
                    'Supplier' => $sparepart->supplier->nama_supplier ?? '',
                    'Stok' => $sparepart->stok,
                    'Harga Beli' => number_format($sparepart->harga_beli, 0, ',', '.') . '/' . ($sparepart->satuan->nama_satuan ?? 'Unit'),
                    'Harga Jual' => number_format($sparepart->harga_jual, 0, ',', '.') . '/' . ($sparepart->satuan->nama_satuan ?? 'Unit'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Kode Sparepart',
            'Nama Sparepart',
            'Kategori',
            'Supplier',
            'Stok',
            'Harga Beli',
            'Harga Jual',
        ];
    }
}
