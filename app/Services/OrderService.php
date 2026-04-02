<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class OrderService
{
    private string $baseUrl;
    private string $key;
    private int $limit;

    public function __construct()
    {
        $this->baseUrl = config('services.wb-api.base_url');
        $this->key = config('services.wb-api.key');
        $this->limit = config('services.wb-api.limit');
    }

    public function importOrders(string $dateFrom, string $dateTo)
    {
        $page = 1;

        try {
            DB::beginTransaction();

            do {
                $response = $this->fetchOrdersPage($dateFrom, $dateTo, $page);

                foreach ($response['data'] as $item) {
                    Order::create($item);
                }

                $page++;

            } while (!empty($response['data']));
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
        }

        return response()->json(['success' => true, 'message' => 'Import completed']);
    }

    public function fetchOrdersPage(string $dateFrom, string $dateTo, int $page): array
    {
        $response = Http::timeout(30)
            ->retry(3, 100)
            ->get($this->baseUrl . 'orders', [
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
                'page' => $page,
                'key' => $this->key,
                'limit' => $this->limit
            ]);

        $data = $response->json();

        return $data;
    }
}
