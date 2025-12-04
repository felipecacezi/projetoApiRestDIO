<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\SupplierSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SupplierSeeder::class);
    }
}
