<?php

namespace App\Imports;

use App\Models\Penjualan;
use App\Models\Sparepart;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class PenjualanImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Pastikan semua kolom penting ada dan tidak kosong
        if (empty($row['tanggal']) || empty($row['nama_sparepart_jasa']) || empty($row['harga_jual']) || empty($row['jumlah']) || empty($row['total_harga'])) {
            return null; // Lewati baris jika data tidak lengkap
        }

        try {
            // Konversi format tanggal
            if (is_numeric($row['tanggal'])) {
                $tanggal = Carbon::parse(Date::excelToDateTimeObject($row['tanggal']))->toDateString();
            } else {
                $tanggal = Carbon::createFromFormat('d/m/Y', trim($row['tanggal']))->toDateString();
            }

            // Membersihkan format angka
            $harga_jual = (int) preg_replace('/\D/', '', $row['harga_jual']);
            $jumlah = (int) preg_replace('/\D/', '', $row['jumlah']);
            $total_harga = (int) preg_replace('/\D/', '', $row['total_harga']);

            // Cek apakah sparepart ada di database
            $sparepart = Sparepart::where('nama_sparepart', trim($row['nama_sparepart_jasa']))->first();

            return new Penjualan([
                'id_transaksi' => $this->generateIdTransaksi(), // ID otomatis
                'nama_konsumen' => trim($row['nama_konsumen']), // Tambahkan nama konsumen
                'id_sparepart' => $sparepart ? $sparepart->id_sparepart : null,
                'nama_jasa' => $sparepart ? null : trim($row['nama_sparepart_jasa']),
                'harga_jual' => $harga_jual,
                'jumlah' => $jumlah,
                'total_harga' => $total_harga,
                'created_at' => $tanggal,
                'updated_at' => now(),
            ]);

        } catch (\Exception $e) {
            Log::error("Gagal mengimport data: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Generate ID transaksi otomatis
     */
    private function generateIdTransaksi()
    {
        $lastTransaction = Penjualan::max('id_transaksi'); // Ambil ID transaksi terakhir
        return $lastTransaction ? $lastTransaction + 1 : 1; // Jika ada, tambah 1; jika kosong, mulai dari 1
    }
}
