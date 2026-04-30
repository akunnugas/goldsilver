<?php

namespace App\Console\Commands;

use App\Console\Commands\Traits\ServiceMaker;
use App\Console\Commands\Traits\TestMaker;
use Illuminate\Console\Command;

class ManagementServiceCommand extends Command
{
    use ServiceMaker, TestMaker;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:management-service {model} {--overwrite} {--no-pagination}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membuat management service, pastikan model valid';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $service = $this->makeManagementService($this->argument('model'), $this->option('no-pagination'));
        $this->makeManagementServiceTest($service, $this->option('no-pagination'));
    }
}
