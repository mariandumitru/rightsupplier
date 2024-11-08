<?php

namespace Database\Seeders;

use App\Jobs\GlobalSeederJob;
use Illuminate\Database\Seeder;

class GlobalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $totalRecords = 1000000;
        $chunkSize = 100;
        $batches = ceil($totalRecords / $chunkSize);

        foreach (range(0, $batches - 1) as $i) {
            GlobalSeederJob::dispatch($i * $chunkSize, $chunkSize);
        }
    }
}
