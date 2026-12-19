<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Branch

        // User::create([
        //     'name' => 'kaushik',
        //     'email' => 'patelkaushik142006@gmail.com',
        //     'password' => Hash::make("1234"),
        //     "company_name"=>"ram ltm",
        //     "role"=>"admin",
        //     "mobile_no"=>"2132654578",
        //     "branch_id"=>"0",
        // ]);
        $this->call([
            branchSeeder::class,
        ]);
    }
}
