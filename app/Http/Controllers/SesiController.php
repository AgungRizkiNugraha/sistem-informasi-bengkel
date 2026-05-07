<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesiController extends Controller
{
    function index()
    {
        return view('login');
    }

    function login(Request $request)
    {
        $request->validate(
            [
                'email' => 'required',
                'password' => 'required'
            ],
            [
                'email.required' => 'Email wajib diisi',
                'password.required' => 'Password wajib diisi'
            ]
        );

        $infologin = [
            'email' => $request->email,
            'password' => $request->password
        ];

        if (Auth::attempt($infologin)) {
            $user = Auth::user();

            // Mapping role ke label custom
            $roleLabels = [
                'pemilik' => 'Pemilik',
                'staf_administrasi' => 'Staf Administrasi',
                'bagian_gudang' => 'Bagian Gudang',
                'kasir' => 'Kasir',
            ];

            // Simpan role_custom ke dalam session
            session(['role_custom' => $roleLabels[$user->role] ?? ucfirst($user->role ?? 'Tidak Diketahui')]);

            // Redirect berdasarkan role
            if ($user->role == 'pemilik') {
                return redirect('pemilik/dashboard');
            } elseif ($user->role == 'staf_administrasi') {
                return redirect('dashboard');
            } elseif ($user->role == 'bagian_gudang') {
                return redirect('sparepartt');
            } elseif ($user->role == 'kasir') {
                return redirect('penjualans/index');
            }
        } else {
            return redirect('')->withErrors('Email dan Password yang dimasukkan tidak sesuai')->withInput();
        }
    }

    function logout()
    {
        Auth::logout();
        session()->forget('role_custom'); // Hapus session saat logout
        return redirect('/');
    }
}
