<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiServiceClient
{
    private string $baseUrl;

    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.ai_service.url', 'http://127.0.0.1:8001'), '/');
        $this->timeout = (int) config('services.ai_service.timeout', 5);
    }

    public function search(string $query, int $topK = 5, string $mode = 'hybrid', ?float $maxPrice = null): ?array
    {
        $payload = [
            'query' => $query,
            'top_k' => $topK,
            'mode' => $mode,
        ];

        if ($maxPrice !== null) {
            $payload['max_price'] = $maxPrice;
        }

        return $this->post('/search', $payload);
    }

    public function chat(?int $userId, string $message, int $topK = 4, array $history = []): ?array
    {
        return $this->post('/rag/chat', [
            'user_id' => $userId,
            'message' => $message,
            'top_k' => $topK,
            'history' => $history,
        ]);
    }

    public function analyzeReviews(?int $shopId, array $reviews): ?array
    {
        return $this->post('/analytics/reviews', [
            'shop_id' => $shopId,
            'reviews' => $reviews,
        ]);
    }

    public function recommend(int $userId, int $topK = 5, string $strategy = 'collaborative', ?array $interactions = null): ?array
    {
        $payload = [
            'user_id' => $userId,
            'top_k' => $topK,
            'strategy' => $strategy,
        ];

        if ($interactions !== null) {
            $payload['interactions'] = $interactions;
        }

        return $this->post('/recommend', $payload);
    }

    public function indexProducts(array $products): ?array
    {
        return $this->post('/index/products', [
            'products' => $products,
        ]);
    }

    private function post(string $path, array $payload): ?array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->acceptJson()
                ->post($this->baseUrl . $path, $payload);

            if ($response->successful()) {
                return $response->json();
            }

            Log::warning('AI service non-success response', [
                'path' => $path,
                'status' => $response->status(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('AI service request failed', [
                'path' => $path,
                'error' => $e->getMessage(),
            ]);
        }

        return null;
    }
}
