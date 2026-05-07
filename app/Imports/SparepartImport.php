<?php

namespace App\Imports;

use App\Models\Sparepart;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Satuan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SparepartImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Ambil harga beli dan satuannya
        [$harga_beli, $satuan] = $this->extractHargaDanSatuan($row['harga_beli']);
        [$harga_jual, ] = $this->extractHargaDanSatuan($row['harga_jual']);

        return new Sparepart([
            'kode_sparepart' => $row['kode_sparepart'],
            'nama_sparepart' => $row['nama_sparepart'],
            'id_kategori' => $this->getKategoriId($row['kategori']),
            'id_supplier' => $this->getSupplierId($row['supplier']),
            'stok' => $row['stok'],
            'id_satuan' => $this->getSatuanId($satuan), // Ambil id_satuan dari harga beli
            'harga_beli' => $harga_beli,
            'harga_jual' => $harga_jual,
        ]);
    }

    private function getKategoriId($nama)
    {
        return Kategori::where('nama_kategori', $nama)->value('id_kategori');
    }

    private function getSupplierId($nama)
    {
        return Supplier::where('nama_supplier', $nama)->value('id_supplier');
    }

    private function getSatuanId($satuan)
    {
        // Jika satuan belum ada di tabel satuan, buat otomatis
        $dataSatuan = Satuan::firstOrCreate(['nama_satuan' => $satuan]);
        return $dataSatuan->id_satuan;
    }

    private function extractHargaDanSatuan($input)
    {
        // Contoh input: "12.000/1.2 liter"
        $parts = explode('/', $input);

        $harga = isset($parts[0]) ? preg_replace('/\D/', '', $parts[0]) : 0;
        $satuan = isset($parts[1]) ? trim($parts[1]) : 'Unit'; // Default ke 'Unit' jika kosong

        return [$harga, $satuan];
    }
}
