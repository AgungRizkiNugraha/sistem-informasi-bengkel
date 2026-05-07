<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Models\Sparepart;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $total_sparepart = Sparepart::count();
        $total_supplier = Supplier::count();
        $total_pembelian = Pembelian::count();
        $total_penjualan = Penjualan::count();


        // Menentukan rentang tanggal 3 bulan terakhir berdasarkan transaksi terakhir
        $latestSaleDate = DB::table('penjualan')->max('created_at');
        if ($latestSaleDate) {
            $endDate = Carbon::parse($latestSaleDate)->endOfMonth();
            $startDate = $endDate->copy()->subMonths(2)->startOfMonth();
        } else {
            $endDate = now(); // Gunakan hari ini sebagai batas akhir
$startDate = $endDate->copy()->subMonths(2)->startOfMonth();
        }

        $totalDays = $startDate->startOfDay()->diffInDays($endDate->endOfDay()) + 2;
        $startMonth = $startDate->translatedFormat('F Y');
        $endMonth = $endDate->translatedFormat('F Y');

        // Mengambil semua sparepart yang memiliki penjualan dalam 3 bulan terakhir
        $fastMovingGlobal = Penjualan::select('id_sparepart', DB::raw('SUM(jumlah) as total_terjual'))
            ->whereNotNull('id_sparepart')
            ->whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->groupBy('id_sparepart')
            ->orderByDesc('total_terjual')
            ->with('sparepart')
            ->get();

        // Menentukan fast-moving berdasarkan aturan Pareto (80/20)
        $totalSold = $fastMovingGlobal->sum('total_terjual');
        $threshold = $totalSold * 0.5; // Ambil sparepart yang menyumbang 50% dari total penjualan

        $runningTotal = 0;
        $fastMovingFiltered = collect();
        foreach ($fastMovingGlobal as $item) {
            $runningTotal += $item->total_terjual;
            $fastMovingFiltered->push($item);
            if ($runningTotal >= $threshold) {
                break;
            }
        }

        // Menghitung penggunaan harian dan maksimum
        $maxDailyUsageData = DB::table(DB::raw("(
                SELECT id_sparepart, DATE(created_at) as sale_date, SUM(jumlah) as daily_total
                FROM penjualan
                WHERE created_at BETWEEN '{$startDate->startOfDay()->toDateTimeString()}' AND '{$endDate->endOfDay()->toDateTimeString()}'
                GROUP BY id_sparepart, sale_date
            ) as sub"))
            ->select('id_sparepart', DB::raw('MAX(daily_total) as max_daily_usage'))
            ->groupBy('id_sparepart')
            ->get()
            ->keyBy('id_sparepart');

        $totalSoldGlobal = Penjualan::select('id_sparepart', DB::raw('SUM(jumlah) as total_terjual_global'))
            ->whereNotNull('id_sparepart')
            ->whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->groupBy('id_sparepart')
            ->get()
            ->keyBy('id_sparepart');

        $chartFastMovingGlobal = $fastMovingFiltered->map(function ($item) use ($maxDailyUsageData, $totalSoldGlobal, $totalDays) {
            $maxUsage = $maxDailyUsageData[$item->id_sparepart]->max_daily_usage ?? 0;
            $totalSold = $totalSoldGlobal[$item->id_sparepart]->total_terjual_global ?? 0;
            $dailyUsage = $totalDays > 0 ? $totalSold / $totalDays : 0;

            return [
                'nama' => $item->sparepart->nama_sparepart ?? 'Unknown',
                'jumlah' => $item->total_terjual,
                'daily_usage' => round($dailyUsage, 2),
                'max_usage' => $maxUsage
            ];
        });

        // Mengambil data stok sparepart
        $spareparts = DB::table('min_max')
            ->join('sparepart', 'min_max.id_sparepart', '=', 'sparepart.id_sparepart')
            ->select('sparepart.id_sparepart', 'sparepart.nama_sparepart', 'min_max.stok', 'min_max.stok_min', 'min_max.stok_max')
            ->get();

        // Filter understock & overstock
        $restockItems = $spareparts->filter(function ($item) {
            return $item->stok < $item->stok_min;
        });

        $overstockItems = $spareparts->filter(function ($item) {
            return $item->stok > $item->stok_max;
        });

        // Estimasi biaya restock
        $estimasiBiayaRestock = $restockItems->sum(function ($item) {
            $sisaRestock = $item->stok_max - $item->stok;
            return $sisaRestock * ($item->harga ?? 0);
        });

        return view('staf_administrasi.dashboard', compact(
            'total_sparepart',
            'fastMovingFiltered',
            'chartFastMovingGlobal',
            'startDate',
            'endDate',
            'startMonth',
            'endMonth',
            'restockItems',
            'overstockItems',
            'estimasiBiayaRestock',
            'total_supplier',
            'total_pembelian',
            'total_penjualan',
        ));
    }









    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        //
    }
}
