<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\AiServiceClient;
use Illuminate\Console\Command;

class SyncAiProducts extends Command
{
    protected $signature = 'ai:sync-products';

    protected $description = 'Sync all available products from MySQL to the FastAPI AI vector index';

    public function handle(AiServiceClient $aiClient): int
    {
        $products = Product::query()
            ->with(['shop.category', 'shop.metrics'])
            ->where('is_available', true)
            ->whereHas('shop', fn ($q) => $q->where('status', 'active'))
            ->get()
            ->map(function (Product $product): array {
                $catName = $product->shop?->category?->name ?? '';
                $text = mb_strtolower($product->name . ' ' . ($product->description ?? '') . ' ' . $catName);

                $tags = [];
                if (str_contains($text, 'chay')) {
                    $tags[] = 'vegan';
                    $tags[] = 'low_oil';
                }
                if (str_contains($text, 'cay') || str_contains($text, 'ớt')) {
                    $tags[] = 'spicy';
                }
                if (str_contains($text, 'nóng') || str_contains($text, 'phở') || str_contains($text, 'bún') || str_contains($text, 'canh')) {
                    $tags[] = 'hot';
                }
                if (str_contains($text, 'salad') || str_contains($text, 'ít dầu') || str_contains($text, 'trà đào')) {
                    $tags[] = 'low_oil';
                }

                $allergens = [];
                if (str_contains($text, 'hải sản') || str_contains($text, 'tôm') || str_contains($text, 'cá')) {
                    $allergens[] = 'seafood';
                }
                if (str_contains($text, 'sữa') || str_contains($text, 'phô mai')) {
                    $allergens[] = 'dairy';
                }
                if (str_contains($text, 'trứng')) {
                    $allergens[] = 'egg';
                }
                if (str_contains($text, 'heo') || str_contains($text, 'sườn') || str_contains($text, 'xúc xích')) {
                    $allergens[] = 'pork';
                }

                return [
                    'id' => $product->id,
                    'shop_id' => $product->shop_id,
                    'shop_name' => $product->shop?->name ?? '',
                    'category' => $catName,
                    'name' => $product->name,
                    'description' => $product->description ?? '',
                    'price' => (float) $product->price,
                    'product_group' => $product->product_group ?? '',
                    'total_sold' => (int) ($product->total_sold ?? 0),
                    'rating_avg' => (float) ($product->shop?->metrics?->rating_avg ?? 0),
                    'tags' => array_values(array_unique($tags)),
                    'allergens' => array_values(array_unique($allergens)),
                    'review_snippets' => [],
                ];
            })
            ->values()
            ->all();

        $result = $aiClient->indexProducts($products);

        if ($result === null) {
            $this->error('Could not reach FastAPI AI service to sync products.');

            return self::FAILURE;
        }

        $this->info('Synced ' . ($result['indexed'] ?? count($products)) . ' products to AI service.');

        return self::SUCCESS;
    }
}
