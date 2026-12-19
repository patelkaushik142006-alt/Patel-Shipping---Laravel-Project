<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class branchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

    DB::table('branches')->insert([
    ['branch_name' => 'Rajkot'],
    ['branch_name' => 'Gandhidham'],
    ['branch_name' => 'Surat'],
    ['branch_name' => 'Ahmedabad'],
]);

    }
}
