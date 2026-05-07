<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Models\Sparepart;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardPemilikController extends Controller
{
    public function index(Request $request)
    {
        $total_sparepart = Sparepart::count();
        $laporan_barangmasuk = Pembelian::count();
        $laporan_barangkeluar = Penjualan::count('id_sparepart');
        // Menentukan rentang tanggal 3 bulan terakhir berdasarkan transaksi terakhir
        $latestSaleDate = DB::table('penjualan')->max('created_at');
        if ($latestSaleDate) {
            $endDate = Carbon::parse($latestSaleDate)->endOfMonth();
            $startDate = $endDate->copy()->subMonths(2)->startOfMonth();
        } else {
            $endDate = now()->endOfMonth();
            $startDate = now()->subMonths(2)->startOfMonth();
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
        $threshold = $totalSold * 0.50; // Ambil sparepart yang menyumbang 80% dari total penjualan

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
            ->select('sparepart.id_sparepart', 'sparepart.nama_sparepart','sparepart.harga_beli', 'min_max.stok', 'min_max.stok_min', 'min_max.stok_max')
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
            return $sisaRestock * ($item->harga_beli);
        });

       // Total Pendapatan dari total_harga di tabel penjualan
    $totalPendapatan = Penjualan::sum('total_harga');

    // Total HPP jika ada kolom harga_beli langsung di tabel penjualan
    $totalHPP = Sparepart::sum('harga_beli'); // Sesuaikan nama kolom jika berbeda

    // Laba Kotor dihitung dari selisih pendapatan dan HPP
    $labaKotor = $totalPendapatan - $totalHPP;

        return view('pemilik.dashboard', compact(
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
            'laporan_barangmasuk',
            'laporan_barangkeluar',
            'totalPendapatan',
            'totalHPP',
            'labaKotor',
        ));
    }

}
