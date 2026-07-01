<?php

namespace Database\Seeders;

use App\Models\LifetimeTire;
use Illuminate\Database\Seeder;

class LifetimeTireSeeder extends Seeder
{
    public function run(): void
    {
        LifetimeTire::factory(40)->create();
    }
}
