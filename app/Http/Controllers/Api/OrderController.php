<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OrderService;


class OrderController extends Controller
{
    public function importOrders(OrderService $orderService)
    {
        $orders = $orderService->importOrders('2026-01-01', '2026-01-03');

        return $orders;
    }
}
