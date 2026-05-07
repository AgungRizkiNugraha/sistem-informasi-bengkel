<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Pembelian;
use App\Models\Sparepart;
use Illuminate\Http\Request;

class PembelianController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Ambil data sparepart
        $spareparts = Sparepart::all();

        // Custom status label
        $statusLabels = [
            'sesuai' => 'Sesuai',
            'tidak_sesuai' => 'Tidak sesuai',
            'pengecekan' => 'Pengecekan',
        ];

        // Ambil data pembelian dengan pagination (10 per halaman)
        $pembelian = Pembelian::with('sparepart.supplier')
            ->orderByDesc('created_at')
            ->paginate(10); // Pagination di sini

        // Tambahkan status custom ke setiap item dalam koleksi
        $pembelian->getCollection()->transform(function ($item) use ($statusLabels) {
            $item->status_custom = $statusLabels[$item->status] ?? ucfirst($item->status);
            return $item;
        });

        // Tangkap parameter dari URL
        $selectedSparepart = $request->id_sparepart;
        $jumlahRestock = $request->jumlah;

        return view('Staf_administrasi.pembelian.index', compact(
            'spareparts',
            'pembelian',
            'selectedSparepart',
            'jumlahRestock'
        ));
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {


        // Debugging untuk memastikan data dikirim
        // dd($spareparts);


        return view('Staf_administrasi.pembelian.create', compact('spareparts'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([

            // 'id_sparepart' => 'required|exists:sparepart,id_sparepart',
            // 'id_supplier' => 'required',
            'harga_beli' => 'required|numeric',
            'jumlah' => 'required|integer|min:1',
        ]);

        $total_harga = $request->harga_beli * $request->jumlah;

        $pembelian = Pembelian::create([
            'id_sparepart' => $request->id_sparepart,
            'id_supplier' => $request->supplier,
            'harga_beli' => $request->harga_beli,
            'jumlah' => $request->jumlah,
            'total_harga' => $total_harga,
            'status' => 'pengecekan',
        ]);

    // **Kirim notifikasi ke gudang**
    Notification::create([
        'id_sparepart' => $pembelian->id_sparepart,
        'message' => "Pembelian baru: {$pembelian->jumlah} unit {$pembelian->sparepart->nama_sparepart} dari Supplier {$pembelian->sparepart->supplier->nama_supplier} seharga Rp" . number_format($pembelian->total_harga, 2, ',', '.') . ". Silakan periksa!",
        'is_read' => false,
        'role' => 'bagian_gudang',
    ]);

        return redirect()->route('pembelian.index')->with('success', 'Data pembelian berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $pembelian = Pembelian::findOrFail($id);
        $spareparts = Sparepart::all();
        return view('pembelian.edit', compact('pembelian', 'spareparts'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_supplier' => 'required|exists:suppliers,id_supplier',
            'id_sparepart' => 'required|exists:spareparts,id_sparepart',
            'harga_beli' => 'required|numeric',
            'jumlah' => 'required|integer|min:1',
        ]);

        $pembelian = Pembelian::findOrFail($id);
        $pembelian->update([
            'id_supplier' => $request->id_supplier,
            'id_sparepart' => $request->id_sparepart,
            'harga_beli' => $request->harga_beli,
            'jumlah' => $request->jumlah,
            'total_harga' => $request->harga_beli * $request->jumlah,
        ]);

        return redirect()->route('pembelian.index')->with('success', 'Data pembelian berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $pembelian = Pembelian::findOrFail($id);
        $pembelian->delete();
        return redirect()->route('pembelian.index')->with('success', 'Data pembelian berhasil dihapus');
    }


}
