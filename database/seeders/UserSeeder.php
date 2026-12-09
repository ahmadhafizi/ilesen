<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserOfficer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $user = User::create([
        //     'name'              => 'MPS Admin',
        //     'email'             => 'mps.admin@email.com',
        //     'email_verified_at' => now(),
        //     'password'          => Hash::make('mps.admin@email.com'),
        //     'remember_token'    => Str::random(10),
        // ]);
        // $user->assignRole('admin');

        $user = User::create([
            'name'              => 'Pegawai Penjaja',
            'email'             => 'pijiofizi@email.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('pijiofizi@email.com'),
            'remember_token'    => Str::random(10),
        ]);
        $user->assignRole('officer1');
    }
}
