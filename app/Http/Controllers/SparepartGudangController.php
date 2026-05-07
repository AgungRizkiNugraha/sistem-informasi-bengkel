<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Notification;
use App\Models\Satuan;
use App\Models\Sparepart;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SparepartGudangController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
     {
         // Query Sparepart dengan relasi kategori, supplier, dan satuan
         $query = Sparepart::with(['kategori', 'supplier', 'satuan'])
             ->orderBy('stok', 'asc'); // Urutkan berdasarkan stok paling sedikit

         // Filter pencarian berdasarkan input 'search'
         if ($request->filled('search')) {
             $query->where(function ($q) use ($request) {
                 $q->where('kode_sparepart', 'like', '%' . $request->search . '%')
                   ->orWhere('nama_sparepart', 'like', '%' . $request->search . '%')
                   ->orWhereHas('kategori', function ($q) use ($request) {
                       $q->where('nama_kategori', 'like', '%' . $request->search . '%');
                   })
                   ->orWhereHas('supplier', function ($q) use ($request) {
                       $q->where('nama_supplier', 'like', '%' . $request->search . '%');
                   });
             });
         }

         // Ambil jumlah entri (default 10)
         $entries = $request->input('entries', 10);

         // Jalankan query dengan pagination
         $sparepartt = $query->paginate($entries);

         // Mengambil sparepart yang stoknya sudah mencapai 1 untuk notifikasi
         $sparepartLowStock = Sparepart::where('stok', 1)->get();

         foreach ($sparepartLowStock as $item) {
             // Cek apakah notifikasi sudah ada untuk item ini agar tidak dobel
             $notifikasiExists = Notification::where('id_sparepart', $item->id_sparepart)
                 ->where('message', 'Stok sparepart ' . $item->nama_sparepart . ' hampir habis!')
                 ->exists();

             if (!$notifikasiExists) {
                 // Simpan notifikasi
                 Notification::create([
                     'id_sparepart' => $item->id_sparepart,
                     'message' => 'Stok sparepart ' . $item->nama_sparepart . ' hampir habis!',
                     'is_read' => 0,
                     'role' => 'bagian_gudang',
                 ]);

             }
         }

         // Return ke view
         return view('bagian_gudang.Sparepart.index', compact('sparepartt'));
     }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $kategoris = Kategori::all();
        $suppliers = Supplier::all();
        $satuans   = Satuan::all();
        return view('bagian_gudang.Sparepart.create', compact('kategoris','suppliers','satuans'));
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
            'kode_sparepart' => 'required|unique:sparepart,kode_sparepart',
            'nama_sparepart' => 'required',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'id_supplier' => 'required|exists:supplier,id_supplier',
            'stok' => 'required|integer',
            'id_satuan' => 'required|exists:satuan,id_satuan',
            'harga_beli' => 'required|integer|min:0',
            'harga_jual' => 'required|integer|min:0',
        ]);

        Sparepart::create($request->all());

        return redirect()->route('sparepartt.index')->with('success', 'Sparepart berhasil ditambahkan.');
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
        $sparepartt = Sparepart::findOrFail($id);
        $kategoris = Kategori::all();
        $suppliers = Supplier::all();
        $satuans   = Satuan::all();
        return view('bagian_gudang.Sparepart.edit', compact('sparepartt', 'kategoris','suppliers','satuans'));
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

            'nama_sparepart' => 'required',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'id_supplier' => 'required|exists:supplier,id_supplier',
            'stok' => 'required|integer',
            'id_satuan' => 'required|exists:satuan,id_satuan',
            'harga_beli' => 'required|integer|min:0',
            'harga_jual' => 'required|integer|min:0',
        ]);

         // Cari sparepart berdasarkan ID dan update
    $sparepartt = Sparepart::findOrFail($id);
    $sparepartt->update($request->all());

        return redirect()->route('sparepartt.index')->with('success', 'Sparepart berhasil ditambahkan.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $sparepart = Sparepart::findOrFail($id);
        $sparepart->delete();

        return redirect()->route('sparepartt.index')->with('success', 'Sparepart berhasil dihapus.');
    }
}
