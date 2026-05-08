<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\ETimeOffice\ETimeOfficeController;


class SyncEtimeAttendance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'etime:sync-attendance';

    /**
     * The console command description.
     *
     * @var string
     */


    protected $description = 'Sync attendance from ETimeOffice API';

    /**
     * Execute the console command.
     *
     * @return int
     */

    public function handle()
    {
        // Call controller method
        $controller = new ETimeOfficeController();
        $controller->syncInOutDataFromCron(); // NEW function created below

        $this->info('ETimeOffice attendance synced successfully.');
    }
}
