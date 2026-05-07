<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class PenjualanKasirController extends Controller
{
    public function index()
    {
        $penjualann = Penjualan::orderBy('created_at', 'desc')->paginate(10);


        return view('kasir.penjualan.index', compact('penjualann'));
    }
}
