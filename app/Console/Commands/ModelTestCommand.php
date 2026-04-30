<?php

namespace App\Console\Commands;

use App\Console\Commands\Traits\TestMaker;
use Illuminate\Console\Command;

class ModelTestCommand extends Command
{
    use TestMaker;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:model-test {model} {--overwrite}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membuat model test case, pastikan model dan factory valid';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->makeModelTest($this->argument('model'));
    }
}
