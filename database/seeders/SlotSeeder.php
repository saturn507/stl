<?php

namespace Database\Seeders;

use App\Models\Slot;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Slot::query()->insert([
            [
                'capacity' => 10,
                'remaining' => 6,
            ],
            [
                'capacity' => 5,
                'remaining' => 0,
            ]
        ]);
    }
}
