<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StockService;


class StockController extends Controller
{
    public function importStocks(StockService $stockService)
    {
        $stocks = $stockService->importStocks();

        return $stocks;
    }
}
