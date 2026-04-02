<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\IncomeService;

class IncomeController extends Controller
{
    public function importIncomes(IncomeService $incomeService)
    {
        $incomes = $incomeService->importIncomes('2026-01-01', '2026-01-31');

        return $incomes;
    }
}
