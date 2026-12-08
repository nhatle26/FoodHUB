<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\Shop;
use App\Models\ShopDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_ai_search_proxies_to_fastapi(): void
    {
        Http::fake([
            '*/search' => Http::response([
                'query' => 'món nóng cay',
                'mode' => 'hybrid',
                'latency_ms' => 4.2,
                'cached' => false,
                'results' => [
                    ['product_id' => 22, 'name' => 'Bún bò Huế cay nồng', 'price' => 60000, 'score' => 0.91],
                ],
            ], 200),
        ]);

        $this->getJson('/ai/search?query=m%C3%B3n%20n%C3%B3ng%20cay')
            ->assertOk()
            ->assertJsonPath('mode', 'hybrid')
            ->assertJsonPath('results.0.product_id', 22);
    }

    public function test_ai_search_falls_back_to_sql_when_ai_service_is_down(): void
    {
        $category = Category::create(['name' => 'Pho', 'slug' => 'pho', 'is_active' => true]);
        $owner = User::factory()->create(['role' => 'shop']);
        $shop = Shop::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'name' => 'Pho Shop',
            'slug' => 'pho-shop',
            'status' => 'active',
        ]);
        ShopDetail::create(['shop_id' => $shop->id, 'phone' => '0900000002', 'address' => '2 Main St']);
        Product::create([
            'shop_id' => $shop->id,
            'name' => 'Phở bò nóng',
            'price' => 55000,
            'is_available' => true,
        ]);

        Http::fake([
            '*/search' => Http::response(['error' => 'down'], 500),
        ]);

        $this->getJson('/ai/search?query=Ph%E1%BB%9F')
            ->assertOk()
            ->assertJsonPath('mode', 'sql_fallback')
            ->assertJsonPath('results.0.name', 'Phở bò nóng');
    }

    public function test_ai_chat_and_recommendations_and_shop_insights(): void
    {
        $category = Category::create(['name' => 'Tra sua', 'slug' => 'tra-sua', 'is_active' => true]);
        $owner = User::factory()->create(['role' => 'shop']);
        $customer = User::factory()->create(['role' => 'customer']);
        $shop = Shop::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'name' => 'Tea Shop',
            'slug' => 'tea-shop',
            'status' => 'active',
        ]);
        ShopDetail::create(['shop_id' => $shop->id, 'phone' => '0900000003', 'address' => '3 Main St']);

        Http::fake([
            '*/rag/chat' => Http::response([
                'answer' => 'Gợi ý [ID:1] Trà sữa trân châu đường đen',
                'citations' => [['product_id' => 1, 'name' => 'Trà sữa trân châu đường đen', 'shop_name' => 'Tea Shop', 'price' => 45000]],
                'constraints_detected' => ['max_budget' => 50000],
                'grounded' => true,
                'refused' => false,
                'cached' => false,
                'latency_ms' => 5.1,
            ], 200),
            '*/recommend' => Http::response([
                'user_id' => $customer->id,
                'strategy_used' => 'item_cf',
                'results' => [['product_id' => 4, 'shop_id' => $shop->id, 'shop_name' => 'Tea Shop', 'name' => 'Trà đào', 'price' => 45000, 'score' => 0.85, 'strategy_used' => 'item_cf']],
            ], 200),
            '*/analytics/reviews' => Http::response([
                'shop_id' => $shop->id,
                'total_reviews' => 1,
                'overall_positive_rate' => 1.0,
                'aspect_summary' => ['taste' => ['positive' => 1, 'negative' => 0, 'neutral' => 0, 'not_mentioned' => 0, 'positive_rate' => 1.0]],
                'reviews' => [],
            ], 200),
        ]);

        $this->postJson('/ai/chat', ['message' => 'Trà sữa dưới 50k'])
            ->assertOk()
            ->assertJsonPath('grounded', true);

        $this->actingAs($customer)
            ->getJson('/ai/recommendations')
            ->assertOk()
            ->assertJsonPath('strategy_used', 'item_cf');

        $this->actingAs($owner)
            ->getJson('/shop/ai-insights')
            ->assertOk()
            ->assertJsonPath('overall_positive_rate', 1);
    }
}
