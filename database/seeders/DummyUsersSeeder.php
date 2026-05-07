<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $userData = [
            [
                'name' => 'Deri Kuncoro',
                'email' => 'pemilik@gmail.com',
                'role' => 'pemilik',
                'password' => bcrypt('123456'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Ipah',
                'email' => 'administrasi@gmail.com',
                'role' => 'staf_administrasi',
                'password' => bcrypt('123456'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Muhammad fahmi',
                'email' => 'gudang@gmail.com',
                'role' => 'bagian_gudang',
                'password' => bcrypt('123456'),
                'email_verified_at' => now(),
            ]
        ];

        foreach ($userData as $key => $val) {
            User::create($val);
        }
    }
}
