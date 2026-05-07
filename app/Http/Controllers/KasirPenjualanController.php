<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirPenjualanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        // Ambil data penjualan per sparepart dan hitung total penjualannya
        $penjualan = Penjualan::select('id_sparepart', DB::raw('SUM(jumlah) as total_terjual'))
            ->groupBy('id_sparepart')
            ->orderByDesc('total_terjual')
            ->take(10)
            ->get();

        // Ambil ID sparepart yang paling banyak terjual
        $sparepartIds = $penjualan->pluck('id_sparepart')->filter()->toArray(); // Filter untuk menghindari nilai null

        // Inisialisasi query sparepart
        $query = Sparepart::with(['kategori', 'satuan']);

        if (!empty($sparepartIds)) {
            // Tambahkan filter untuk hanya menampilkan sparepart yang ada dalam daftar
            $query->whereIn('id_sparepart', $sparepartIds);

            // Pastikan `orderByRaw` hanya dijalankan jika ada sparepartIds
            $query->orderByRaw("FIELD(id_sparepart, " . implode(',', $sparepartIds) . ")");
        }

        // Filter pencarian
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_sparepart', 'like', "%{$search}%")
                  ->orWhere('kode_sparepart', 'like', "%{$search}%");
            });
        }

        // Ambil data dengan paginasi
        $sparepart = $query->paginate(10);

        return view('kasir.penjualans.index', compact('sparepart', 'penjualan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cart' => 'required|array',
            'nama_konsumen' => 'required|string|max:255',
        ]);

        $cart = $request->input('cart');

        if (empty($cart) || !is_array($cart)) {
            return response()->json(['success' => false, 'message' => 'Keranjang belanja kosong atau data tidak valid.']);
        }

        DB::beginTransaction();
        try {
            $lastTransaction = Penjualan::latest('id_transaksi')->first();
            $newTransactionId = $lastTransaction ? $lastTransaction->id_transaksi + 1 : 1001;

            $totalHarga = 0;

            foreach ($cart as $item) {
                if (!empty($item['id'])) {
                    $sparepart = Sparepart::find($item['id']);

                    if (!$sparepart) {
                        return response()->json(['success' => false, 'message' => 'Sparepart tidak ditemukan.']);
                    }

                    if ($sparepart->stok < $item['quantity']) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Stok tidak mencukupi untuk ' . $sparepart->nama_sparepart
                        ]);
                    }

                    Penjualan::create([
                        'id_transaksi' => $newTransactionId,
                        'id_sparepart' => $item['id'],
                        'nama_jasa' => null,
                        'harga_jual' => $item['price'],
                        'jumlah' => $item['quantity'],
                        'total_harga' => $item['price'] * $item['quantity'],
                        'nama_konsumen' => $request->nama_konsumen,
                    ]);

                    $sparepart->decrement('stok', $item['quantity']);
                } else {
                    Penjualan::create([
                        'id_transaksi' => $newTransactionId,
                        'id_sparepart' => null,
                        'nama_jasa' => $item['name'],
                        'harga_jual' => $item['price'],
                        'jumlah' => 1,
                        'total_harga' => $item['price'],
                        'nama_konsumen' => $request->nama_konsumen,
                    ]);
                }

                $totalHarga += $item['price'] * ($item['quantity'] ?? 1);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Pembelian berhasil!',
                'total' => $totalHarga,
                'print_url' => route('penjualans.print', ['id' => $newTransactionId]),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    public function printReceipt($id)
    {
        $penjualan = Penjualan::where('id_transaksi', $id)->get();

        if ($penjualan->isEmpty()) {
            abort(404, 'Transaksi tidak ditemukan');
        }

        $transaksi = Penjualan::where('id_transaksi', $id)->first();

        return view('kasir.penjualans.nota', compact('transaksi', 'penjualan'));
    }
}
