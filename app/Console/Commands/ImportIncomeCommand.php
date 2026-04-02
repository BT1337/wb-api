<?php

namespace App\Console\Commands;

use App\Services\IncomeService;
use Illuminate\Console\Command;

class ImportIncomeCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ImportIncomes:command {dateFrom} {dateTo}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(IncomeService $incomeService)
    {
        $dateFrom = $this->argument('dateFrom');
        $dateTo = $this->argument('dateTo');

        $incomeService->importIncomes($dateFrom, $dateTo);

        $this->info('Импорт завершен успешно!');
    }
}
