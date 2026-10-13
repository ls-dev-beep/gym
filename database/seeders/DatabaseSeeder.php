<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['nombre' => 'administrador'],
            ['nombre' => 'recepcion'],
            ['nombre' => 'entrenador'],
            ['nombre' => 'socio'],
        ]);

        DB::table('sucursales')->insert([
            ['nombre' => 'Sucursal principal'],
        ]);
    }
}
