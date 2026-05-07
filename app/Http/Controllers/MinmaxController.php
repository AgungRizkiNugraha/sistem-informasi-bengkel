<?php

namespace App\Http\Controllers;

use App\Models\Minmax;
use App\Models\Notification;
use App\Models\Sparepart;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MinmaxController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $minmax = Minmax::paginate(10);
        return view('Staf_administrasi.minmax.index', compact('minmax'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $spareparts = Sparepart::all();
        $query = $request->input('query');

    // Jika ada pencarian, filter berdasarkan nama sparepart
    if ($query) {
        $spareparts = Sparepart::where('nama_sparepart', 'LIKE', "%{$query}%")->limit(5)->get();
    } else {
        $spareparts = Sparepart::all();
    }
        return view('Staf_administrasi.minmax.create', compact('spareparts'));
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
            'id_sparepart' => 'required|exists:sparepart,id_sparepart',
            'stok' => 'required|integer',
            'daily_usage' => 'required|integer',
            'max_usage' => 'required|integer',
            'lead_time' => 'required|integer',
        ]);

        // Ambil stok dari tabel sparepart
        $sparepart = Sparepart::findOrFail($request->id_sparepart);
        $stok = $sparepart->stok; // Ambil stok otomatis

        // Hitung Safety Stock
        $safety_stock = ($request->max_usage - $request->daily_usage) * $request->lead_time;
        // Hitung Stok Minimum (ROP)
        $stok_min = ($request->daily_usage * $request->lead_time) + $safety_stock;
        // Hitung Stok Maksimum
        $stok_max = 2 * ($request->daily_usage * $request->lead_time) + $safety_stock;
        // Hitung jumlah restock
        $restock = ($stok_max - $stok_min);

        // **Nyambungkan ke Reorder Point (ROP)**
        // Jika stok lebih kecil dari ROP (stok_min), maka statusnya "Restock"
        $status = ($stok < $stok_min) ? 'Restock' : 'Aman';

        // Simpan ke database
        Minmax::create([
            'id_sparepart' => $request->id_sparepart,
            'stok' => $stok,
            'daily_usage' => $request->daily_usage,
            'max_usage' => $request->max_usage,
            'lead_time' => $request->lead_time,
            'safety_stock' => $safety_stock,
            'stok_min' => $stok_min,
            'stok_max' => $stok_max,
            'restock' => $restock,
            'status' => $status, // Status nyambung ke ROP
        ]);

        return redirect()->route('minmaxindex')->with('success', 'Data Min-Max berhasil disimpan.');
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $minmax = Minmax::findOrFail($id);
        $minmax->delete();

        return redirect()->route('minmaxindex')->with('success', 'Min Max berhasil dihapus.');
    }

    public function getStok($id)
{
    $spareparts = Sparepart::findOrFail($id);
    return response()->json(['stok' => $spareparts->stok]);
}
public function getUsage(Request $request)
{
    $request->validate([
        'id_sparepart' => 'required|exists:sparepart,id_sparepart'
    ]);

    $sparepart = Sparepart::findOrFail($request->id_sparepart);

    // Cari tanggal transaksi terbaru
    $latestTransaction = DB::table('penjualan')
        ->where('id_sparepart', $sparepart->id_sparepart)
        ->max('created_at');

    if (!$latestTransaction) {
        return response()->json([
            'daily_usage' => 0,
            'max_usage'   => 0,
        ]);
    }

    // Mulai hitung dari 3 bulan sebelum transaksi terbaru
    $startDate = Carbon::parse($latestTransaction)->subMonths(3)->startOfMonth();
    $endDate = Carbon::parse($latestTransaction)->endOfMonth();
    $totalDays = $endDate->diffInDays($startDate) + 2;

    // Total penjualan dalam 3 bulan terakhir
    $totalSold = DB::table('penjualan')
        ->where('id_sparepart', $sparepart->id_sparepart)
        ->whereBetween('created_at', [$startDate, $endDate])
        ->sum('jumlah');

    // Hitung daily_usage (minimal 1 jika hasilnya kurang dari 1)
    $daily_usage = $totalDays > 0 ? max(1, round($totalSold / $totalDays, 2)) : 1;

    // Cari max_usage dalam rentang ini
    $maxRecord = DB::table('penjualan')
        ->select(DB::raw('DATE(created_at) as sale_date, SUM(jumlah) as total_sales'))
        ->where('id_sparepart', $sparepart->id_sparepart)
        ->whereBetween('created_at', [$startDate, $endDate])
        ->groupBy(DB::raw('DATE(created_at)'))
        ->orderByDesc('total_sales')
        ->first();

    $max_usage = $maxRecord ? (int) $maxRecord->total_sales : 0;

    return response()->json([
        'daily_usage' => $daily_usage,
        'max_usage'   => $max_usage,
    ]);
}


public function updateStatus()
{
    $minmax = Minmax::with('sparepart')->get();
    $minmax = MinMax::with('sparepart.satuan')->get();

    foreach ($minmax as $item) {
        $stok = $item->sparepart->stok;

        // **Hitung ulang Reorder Point & Restock**
        $restock = max(0, $item->stok_min - $stok);
        $overstock = max(0, $stok - $item->stok_max);
        $status = 'Aman';

        // **Cek kondisi stok**
        if ($stok < $item->stok_min) {
            $status = 'Restock';

            // Cek apakah notifikasi sudah ada untuk sparepart ini
            $existingNotification = Notification::where('id_sparepart', $item->id_sparepart)
                ->where('is_read', false)
                ->first();


            if (!$existingNotification) {
                // Kirim ke staf administrasi
                Notification::create([
                    'id_sparepart' => $item->id_sparepart,
                    'message' => "Stok {$item->sparepart->nama_sparepart} kurang dari minimal! Restock diperlukan sebanyak {$restock} {$item->sparepart->satuan->nama_satuan}.",
                    'is_read' => false,
                    'role' => 'staf_administrasi',

                ]);

                // Kirim ke bagian_gudang
                Notification::create([
                    'id_sparepart' => $item->id_sparepart,
                    'message' => "Stok {$item->sparepart->nama_sparepart} kurang dari minimal! Restock diperlukan sebanyak {$restock} {$item->sparepart->satuan->nama_satuan}.",
                    'is_read' => false,
                    'role' => 'bagian_gudang',

                ]);


            }

        } elseif ($stok > $item->stok_max) {
            $status = 'Overstock';

            // Cek apakah notifikasi sudah ada untuk sparepart ini
            $existingNotification = Notification::where('id_sparepart', $item->id_sparepart)
                ->where('is_read', false)
                ->first();

            if (!$existingNotification) {
                 // Kirim ke staf administrasi
                Notification::create([
                    'id_sparepart' => $item->id_sparepart,
                    'message' => "Stok {$item->sparepart->nama_sparepart} melebihi batas maksimal! Overstock sebanyak {$overstock} {$item->sparepart->satuan->nama_satuan}.",
                    'is_read' => false,
                    'role' => 'staf_administrasi',
                ]);

                // Kirim ke bagian_gudang
                Notification::create([
                    'id_sparepart' => $item->id_sparepart,
                    'message' => "Stok {$item->sparepart->nama_sparepart} melebihi batas maksimal! Overstock sebanyak {$overstock} {$item->sparepart->satuan->nama_satuan}.",
                    'is_read' => false,
                    'role' => 'bagian_gudang',
                ]);
            }
        }

        // **Update Status & Reorder Point di Database**
        $item->update([
            'status' => $status,
            'restock' => $restock,
        ]);
    }

    return response()->json(['minmax' => $minmax]);
}





}

