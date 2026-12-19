<?php

namespace Database\Seeders;

use App\Models\DiningTable;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['01', '02', '03', '04', '05'] as $number) {
            DiningTable::withTrashed()->updateOrCreate(
                ['table_number' => $number],
                [
                    'name' => 'Meja '.$number,
                    'qr_token' => hash('sha256', 'kedai-iteng-table-'.$number),
                    'is_active' => true,
                    'notes' => null,
                    'deleted_at' => null,
                ]
            );
        }
    }
}
