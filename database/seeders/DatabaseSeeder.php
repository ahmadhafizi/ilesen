<?php

namespace Database\Seeders;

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
        $this->call(RoleSeeder::class);
        $this->call(UserSeeder::class);
        // $this->call(FillingAssistanceSeeder::class);
        // $this->call(LicenseSeeder::class);
        // $this->call(ZoneSeeder::class);
        $this->call(PermitDocumentSeeder::class);
        $this->call(PermitTypeSeeder::class);
    }
}
