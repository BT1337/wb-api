<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class StockService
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

    public function importStocks()
    {
        $dateFrom = now()->format('Y-m-d');

        $page = 1;

        try {
            DB::beginTransaction();

            do {
                $response = $this->fetchStocksPage($dateFrom, $page);

                foreach ($response['data'] as $item) {
                    Stock::create($item);
                }

                $page++;

            } while (!empty($response['data']));
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
        }

        return response()->json(['success' => true, 'message' => 'Import completed']);
    }

    public function fetchStocksPage(string $dateFrom, int $page): array
    {
        $response = Http::timeout(30)
            ->retry(3, 100)
            ->get($this->baseUrl . 'stocks', [
                'dateFrom' => $dateFrom,
                'page' => $page,
                'key' => $this->key,
                'limit' => $this->limit
            ]);

        $data = $response->json();

        return $data;
    }
}
