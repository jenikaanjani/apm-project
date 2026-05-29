<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            [
                'email' => 'mamansuparman@gmail.com'
            ],
            [
                'nik' => '123456',
                'name' => 'Maman Suparman',
                'jeniskelamin' => 'laki-laki',
                'alamat' => 'JL. Indonesia Raya',
                'notelepon' => '087111111111',
                'role' => 'Admin',
                'password' => bcrypt('123456')
            ]
        );
    }
}