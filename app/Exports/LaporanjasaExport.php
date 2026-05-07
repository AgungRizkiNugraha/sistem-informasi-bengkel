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

class LaporanjasaExport implements FromCollection, WithHeadings, WithMapping, Responsable, WithColumnFormatting
{
    use Exportable;
    private $fileName = 'laporan_layanan_jasa.xlsx';
    private $search, $start_date, $end_date;

    public function __construct($search = null, $start_date = null, $end_date = null)
    {
        $this->search = $search;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }

    public function collection()
    {
       // Ambil hanya layanan jasa (id_sparepart harus NULL)
       $query = Penjualan::whereNull('id_sparepart');



        if ($this->start_date && $this->end_date) {
            $query->whereBetween('created_at', [$this->start_date, $this->end_date]);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Nama Layanan Jasa',
            'Harga Jual',
        ];
    }

    public function map($laporanKeluar): array
    {
        return [
            $laporanKeluar->created_at->format('Y-m-d'),
            $laporanKeluar->nama_jasa ?? '-',
            $laporanKeluar->harga_jual,

        ];
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Format angka dengan pemisah ribuan
        ];
    }
}
