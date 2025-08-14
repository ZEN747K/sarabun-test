<?php

namespace Database\Seeders;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CentralPositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = DB::table('positions')
            ->where('position_name', 'not like', 'กองกลาง%')
            ->pluck('position_name');
        foreach ($positions as $name) {
            $centralName = 'กองกลาง ' . $name;
            $exists = DB::table('positions')
                ->where('position_name', $centralName)
                ->exists();
            if (!$exists) {
                DB::table('positions')->insert([
                    'position_name' => $centralName,
                    
                ]);
            }
        }

        $centralEngineer = DB::table('positions')->where('position_name', 'กองกลาง กองช่าง')->first();
        if ($centralEngineer) {
            $userExists = DB::table('users')->where('username', 'engineer_central@example.com')->exists();
            if (!$userExists) {
                DB::table('users')->insert([
                    'fullname' => 'กองกลางกองช่าง',
                    'username' => 'engineer_central@example.com',
                    'email' => 'engineer_central@example.com',
                    'password' => Hash::make('password'),
                    'permission_id' => 1,
                    'position_id' => $centralEngineer->id,
                    'signature' => '',
                    'remember_token' => '',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                    
                ]);
            }
        }
    }
}