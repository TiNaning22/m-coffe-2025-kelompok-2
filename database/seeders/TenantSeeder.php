<?php

namespace Database\Seeders;

use App\Models\Tenant;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        Tenant::firstOrCreate(
            ['id' => 1],
            [
                'name' => 'M-Coffee',
                'slug' => 'm-coffee',
                'is_active' => true,
            ]
        );
    }
}
