<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\Zkteco\ZktecoController;

class SyncZktecoAttedance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'zkteco:sync-attendance';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync attendance from ZKTeco API';

    /**
     * Execute the console command.
     *
     * @return int
     */

    public function handle()
    {
        $controller = new ZktecoController();
        $controller->syncInOutDataFromCron();

        $this->info('ZKTeco attendance synced successfully.');
    }
}
