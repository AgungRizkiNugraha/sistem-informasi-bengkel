<?php

namespace App\Exports;

use App\Models\Penjualan;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class LaporanBarangKeluarExport implements FromCollection, WithHeadings, WithMapping, Responsable, WithColumnFormatting
{
    use Exportable;

    private $fileName = 'laporan_barang_keluar.xlsx';
    private $search, $start_date, $end_date;

    public function __construct($search = null, $start_date = null, $end_date = null)
    {
        $this->search = $search;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }

    public function collection()
    {
        $query = Penjualan::whereNotNull('id_sparepart'); // Hanya ambil sparepart, tidak jasa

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
            'Harga Jual',
            'Stok Keluar'
        ];
    }

    public function map($laporanKeluar): array
    {
        return [
            $laporanKeluar->created_at->format('Y-m-d'),
            $laporanKeluar->sparepart->kode_sparepart ?? '-',
            $laporanKeluar->sparepart->nama_sparepart ?? '-',
            $laporanKeluar->sparepart->kategori->nama_kategori ?? '-',
            $laporanKeluar->sparepart->supplier->nama_supplier ?? '-',
            $laporanKeluar->harga_jual,
            $laporanKeluar->jumlah
        ];
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Format angka dengan pemisah ribuan
        ];
    }
}
