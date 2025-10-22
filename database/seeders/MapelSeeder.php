<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MapelSeeder extends Seeder
{
     public function run(): void
     {
          DB::table('mapel')->insert([
               ['nama' => 'MATEMATIKA'],
               ['nama' => 'IPA'],
               ['nama' => 'IPS'],
               ['nama' => 'SOSIOLOGI'],
          ]);
     }
}
