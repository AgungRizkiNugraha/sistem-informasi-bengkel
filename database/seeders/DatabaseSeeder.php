<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $userData = [
            // [
            //     'name' => 'Deri Kuncoro',
            //     'email' => 'pemilik@gmail.com',
            //     'role' => 'pemilik',
            //     'password' => bcrypt('123456'),

            // ],
            // [
            //     'name' => 'Ipah',
            //     'email' => 'administrasi@gmail.com',
            //     'role' => 'staf_administrasi',
            //     'password' => bcrypt('123456'),

            // ],
            // [
            //     'name' => 'Muhammad fahmi',
            //     'email' => 'gudang@gmail.com',
            //     'role' => 'bagian_gudang',
            //     'password' => bcrypt('123456'),

            // ],

            [
                'name' => 'mukhlis',
                'email' => 'kasir@gmail.com',
                'role' => 'kasir',
                'password' => bcrypt('123456'),

            ]
        ];

        foreach ($userData as $key => $val) {
            User::create($val);
        }
    }
}
