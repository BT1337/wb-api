<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SaleService;


class SaleController extends Controller
{

    public function importSales(SaleService $saleService)
    {
        $sales = $saleService->importSales('2026-01-01', '2026-01-03');

        return $sales;
    }
}
