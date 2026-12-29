<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class KewanganSeeder extends Seeder
{
    public function run()
    {
        $role  = Role::firstOrCreate(['name' => 'kewangan', 'guard_name' => 'web']);
        $email = 'mps.kewangan@email.com';
        $user  = User::where('email', $email)->first();

        if (empty($user)) {
            $user                    = new User;
            $user->name              = 'MPS Kewangan';
            $user->email             = $email;
            $user->email_verified_at = now();
            $user->password          = Hash::make($email);
            $user->remember_token    = Str::random(10);
            $user->save();
        }

        $user->syncRoles([$role]);
    }
}
