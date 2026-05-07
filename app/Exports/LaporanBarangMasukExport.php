<?php

namespace App\Exports;

use App\Models\Pembelian;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class LaporanBarangMasukExport implements FromCollection, WithHeadings, WithMapping, Responsable, WithColumnFormatting
{
    use Exportable;

    private $fileName = 'laporan_barang_masuk.xlsx';
    private $search, $start_date, $end_date;

    public function __construct($search = null, $start_date = null, $end_date = null)
    {
        $this->search = $search;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }

    public function collection()
    {
        $query = Pembelian::query();

        if ($this->search) {
            $query->whereHas('sparepart', function ($q) {
                $q->where('nama_sparepart', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->start_date && $this->end_date) {
            $query->whereBetween('created_at', [$this->start_date, $this->end_date]);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Kode Sparepart',
            'Nama Sparepart',
            'Kategori',
            'Supplier',
            'Harga Beli',
            'Stok Masuk'
        ];
    }

    public function map($laporanmasuk): array
    {
        return [
            $laporanmasuk->created_at->format('Y-m-d'),
            $laporanmasuk->sparepart->kode_sparepart,
            $laporanmasuk->sparepart->nama_sparepart,
            $laporanmasuk->sparepart->kategori->nama_kategori,
            $laporanmasuk->sparepart->supplier->nama_supplier,
            $laporanmasuk->harga_beli,
            $laporanmasuk->jumlah
        ];
    }

    public function columnFormats(): array
{
    return [
        'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Format angka dengan pemisah ribuan
    ];
}

}
