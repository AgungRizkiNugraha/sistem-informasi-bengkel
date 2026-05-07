<?php

namespace App\Http\Controllers;

use App\Exports\LaporanjasaExport;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanjasaController extends Controller
{
    public function index(Request $request)
    {
        // Ambil hanya layanan jasa (id_sparepart harus NULL)
        $query = Penjualan::whereNull('id_sparepart');

        if ($request->filled('search')) {
            $query->where('nama_jasa', 'like', '%' . $request->search . '%');
        }

        if ($request->filled(['start_date', 'end_date'])) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        // Sorting berdasarkan tanggal
        $sort_by = $request->input('sort_by', 'desc'); // Default terbaru
        $query->orderBy('created_at', $sort_by);

        $entries = $request->input('entries', 10); // Default 10
        $laporanjasa = $query->paginate($entries);

        return view('Pemilik.jasa.index', compact('laporanjasa'));
    }

    public function cetakExcel(Request $request)
    {
        return Excel::download(new LaporanjasaExport(
            $request->search,
            $request->start_date,
            $request->end_date
        ), 'laporan_layanan_jasa.xlsx');
    }
}
