<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
{
    // Mapping role ke label custom
    $roleLabels = [
        'pemilik' => 'Pemilik',
        'staf_administrasi' => 'Staf Administrasi',
        'bagian_gudang' => 'Bagian Gudang',
        'kasir' => 'Kasir',
    ];

    // Ambil data user dengan paginasi
    $users = User::paginate(10);

    // Tambahkan atribut 'role_custom' tanpa mengubah data asli dalam database
    $users->getCollection()->transform(function ($user) use ($roleLabels) {
        $user->role_custom = $roleLabels[$user->role] ?? ucfirst($user->role ?? 'Tidak Diketahui');
        return $user;
    });

        return view('Staf_administrasi.Users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('Staf_administrasi.Users.create', [
            'title' => 'New User',
            'users' => User::paginate(10)
        ]);

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $users =  new User;
        $users->name = $request->get('name');
        $users->email = $request->get('email');
        $users->password = bcrypt($request->get('password'));
        $users->role = $request->get('role');
        $users->save();
        return redirect()->route('Usersindex');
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
    public function destroy($id,$users)
    {
        if (Auth::id() == $users->getKey()) {
            return redirect()->route('staf_administrasi.Users.index')->with('warning', 'Can not delete yourself!');
        }

        $users->delete();

        return redirect()->route('staf_administrasi.Users.index')->with('message', 'User deleted successfully!');
    }
}
