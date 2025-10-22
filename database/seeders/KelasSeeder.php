<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kelas')->insert([
            ['nama' => 'X IPA 1'],
            ['nama' => 'X IPA 2'],
            ['nama' => 'XI IPA 1'],
            ['nama' => 'XI IPS 1'],
        ]);
    }
}
