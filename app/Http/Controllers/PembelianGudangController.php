<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Pembelian;
use App\Models\Sparepart;
use Illuminate\Http\Request;

class PembelianGudangController extends Controller
{
    public function index()
    {
      // Custom status label
      $statusLabels = [
        'sesuai' => 'Sesuai',
        'tidak_sesuai' => 'Tidak sesuai',
        'pengecekan' => 'Pengecekan',
    ];

    // Ambil data pembelian dengan pagination (10 per halaman)
    $pembeliann = Pembelian::with('sparepart.supplier')
        ->orderByDesc('created_at')
        ->paginate(10); // Pagination di sini

    // Tambahkan status custom ke setiap item dalam koleksi
    $pembeliann->getCollection()->transform(function ($item) use ($statusLabels) {
        $item->status_custom = $statusLabels[$item->status] ?? ucfirst($item->status);
        return $item;
    });


  return view('bagian_gudang.pembelian.index', compact('pembeliann'));
    }

    public function show($id)
    {
        $pembelian = Pembelian::findOrFail($id);
        return response()->json($pembelian);
    }

    public function approve(Request $request, $id)
    {
        $pembelian = Pembelian::findOrFail($id);

        if (!$pembelian) {
            return response()->json(['success' => false, 'message' => 'Pembelian tidak ditemukan']);
        }

        $status = $request->status;

        if ($status == 'pengecekan') {
            $pembelian->status = 'pengecekan';
            $pembelian->save();

            return response()->json(['success' => true, 'message' => 'Status berubah menjadi Pengecekan']);
        }

        // Jika sesuai, tambahkan ke stok sparepart
        if ($status == 'sesuai') {
            $sparepart = Sparepart::find($pembelian->id_sparepart);
            if ($sparepart) {
                $sparepart->stok += $pembelian->jumlah;
                $sparepart->save();
            }
        }

        // Update status pembelian
        $pembelian->status = $status;
        $pembelian->save();

        $statusLabels = [
            'sesuai' => 'Sesuai',
            'tidak_sesuai' => 'Tidak sesuai',
        ];

        // Gunakan status custom, jika tidak ada di array, pakai default dari DB
        $statusCustom = $statusLabels[$status] ?? ucfirst($status);


         // Kirim notifikasi ke staf administrasi
    Notification::create([
        'id_sparepart' => $pembelian->id_sparepart,
        'message' => "Pembelian sparepart {$pembelian->sparepart->nama_sparepart} dari Supplier {$pembelian->sparepart->supplier->nama_supplier} sebanyak {$pembelian->jumlah} telah disetujui sebagai '$statusCustom'",
        'is_read' => 0,
        'role' => 'staf_administrasi',
    ]);
        return response()->json(['success' => true, 'message' => 'Status berhasil diperbarui']);
    }





}
