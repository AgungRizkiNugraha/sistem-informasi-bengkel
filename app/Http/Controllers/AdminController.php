<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    function index()
    {
        return view('login');
    }
    function pemilik()
    {
        return view('Pemlik.dashboard');
    }
    function staf_administrasi()
    {
        return view('staf_administrasi.dashboard');

    }
    function bagian_gudang()
    {
        return view('bagian_gudang.sparepart.index');
    }
    function kasir()
    {
        return view('kasir.penjualans.index');
    }
}
