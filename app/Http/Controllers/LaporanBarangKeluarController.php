<?php

namespace App\Http\Controllers;

use App\Exports\LaporanBarangKeluarExport;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanBarangKeluarController extends Controller
{
    public function index(Request $request)
    { $query = Penjualan::whereNotNull('id_sparepart'); // Hanya ambil data sparepart

        if ($request->filled('search')) {
            $query->whereHas('sparepart', function ($q) use ($request) {
                $q->where('kode_sparepart', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_sparepart', 'like', '%' . $request->search . '%')
                  ->orWhereHas('kategori', function ($q2) use ($request) {
                      $q2->where('nama_kategori', 'like', '%' . $request->search . '%');
                  });
            });
        }

        if ($request->filled(['start_date', 'end_date'])) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        // Sorting berdasarkan tanggal
        $sort_by = $request->input('sort_by', 'desc'); // Default terbaru
        $query->orderBy('created_at', $sort_by);

        $entries = $request->input('entries', 10); // Default 10
        $laporankeluar = $query->paginate($entries);

        return view('Pemilik.penjualan.index', compact('laporankeluar'));
    }

    public function cetakExcel(Request $request)
    {
        return Excel::download(new LaporanBarangKeluarExport($request->search, $request->start_date, $request->end_date), 'laporan_barang_keluar.xlsx');
    }
}
