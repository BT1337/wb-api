<?php

namespace App\Console\Commands;

use App\Http\Controllers\Api\SaleController;
use App\Services\OrderService;
use App\Services\SaleService;
use Illuminate\Console\Command;

class ImportSalesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ImportSales:command {dateFrom} {dateTo}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(SaleService $saleService)
    {
        $dateFrom = $this->argument('dateFrom');
        $dateTo = $this->argument('dateTo');


        $saleService->importSales($dateFrom, $dateTo);

        $this->info('Импорт завершен успешно!');
    }
}
