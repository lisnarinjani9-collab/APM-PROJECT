<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run()
    {
        // User::factory(10)->create();
        $dataNewAdmin =[
            'nik'            => '123456',
            'name'           => 'Lisna Rinjani',
            'jeniskelamin'   => 'Perempuan',
            'alamat'         => 'Jl. Jlnin aja dulu',
            'notelepon'      => '0831700000',
            'role'           => 'Admin',
            'email'          => 'lisnarinjani9@gmail.com',
            'password' => Hash::make('123456')
        ];
        User::create($dataNewAdmin);
    }
}
