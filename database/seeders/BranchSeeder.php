<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        Branch::updateOrCreate(['code' => 'HQ'], [
            'name' => 'Headquarters',
            'address' => 'Main office',
            'phone' => '+1 555 1000',
            'is_active' => true,
        ]);

        Branch::updateOrCreate(['code' => 'WH1'], [
            'name' => 'Warehouse 1',
            'address' => 'Storage branch',
            'phone' => '+1 555 1001',
            'is_active' => true,
        ]);
    }
}
