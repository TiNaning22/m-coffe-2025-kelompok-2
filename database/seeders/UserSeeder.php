<?php

namespace Database\Seeders;

use App\Models\Outlet;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $firstOutletId = Outlet::value('id');

        User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'outlet_id' => $firstOutletId,
            ]
        );

        $kasir = User::firstOrCreate(
            ['email' => 'kasir@kasir.com'],
            [
                'name' => 'Kasir',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'outlet_id' => $firstOutletId,
            ]
        );

        Shift::firstOrCreate(
            ['user_id' => $kasir->id],
            [
                'outlet_id' => $kasir->outlet_id,
                'start_time' => now(),
                'end_time' => now()->addHours(8),
            ]
        );
    }
}
