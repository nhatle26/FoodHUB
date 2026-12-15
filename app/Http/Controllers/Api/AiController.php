<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\Shop;
use App\Services\AiServiceClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AiController extends Controller
{
    public function __construct(
        protected AiServiceClient $aiClient
    ) {}

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'query' => ['required', 'string', 'max:300'],
            'top_k' => ['nullable', 'integer', 'min:1', 'max:20'],
            'mode' => ['nullable', 'in:hybrid,bm25,vector,keyword'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $topK = (int) ($validated['top_k'] ?? 5);
        $mode = $validated['mode'] ?? 'hybrid';
        $maxPrice = isset($validated['max_price']) ? (float) $validated['max_price'] : null;

        $aiResult = $this->aiClient->search($validated['query'], $topK, $mode, $maxPrice);
        if ($aiResult !== null) {
            $aiResult['results'] = $this->attachProductImages($aiResult['results'] ?? []);
            return response()->json($aiResult);
        }

        // Graceful SQL fallback when AI microservice is unavailable
        $fallback = Product::query()
            ->with('shop:id,name')
            ->where('is_available', true)
            ->when($maxPrice !== null, fn ($q) => $q->where('price', '<=', $maxPrice))
            ->where(function ($q) use ($validated) {
                $term = '%' . $validated['query'] . '%';
                $q->where('name', 'like', $term)->orWhere('description', 'like', $term);
            })
            ->orderByDesc('total_sold')
            ->limit($topK)
            ->get()
            ->map(fn (Product $p) => [
                'product_id' => $p->id,
                'shop_id' => $p->shop_id,
                'shop_name' => $p->shop?->name ?? '',
                'name' => $p->name,
                'description' => $p->description ?? '',
                'price' => (float) $p->price,
                'category' => $p->product_group ?? '',
                'score' => 1.0,
                'matched_reason' => 'SQL fallback',
            ]);

        return response()->json([
            'query' => $validated['query'],
            'mode' => 'sql_fallback',
            'cached' => false,
            'results' => $fallback,
        ]);
    }

    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
            'top_k' => ['nullable', 'integer', 'min:1', 'max:10'],
            'history' => ['nullable', 'array', 'max:10'],
            'history.*.role' => ['required_with:history', 'in:user,assistant'],
            'history.*.content' => ['required_with:history', 'string', 'max:500'],
        ]);

        $aiResult = $this->aiClient->chat(
            Auth::id(),
            $validated['message'],
            (int) ($validated['top_k'] ?? 4),
            $validated['history'] ?? []
        );

        if ($aiResult === null) {
            return response()->json([
                'answer' => 'Dịch vụ AI tư vấn tạm thời không khả dụng. Vui lòng thử lại sau.',
                'citations' => [],
                'grounded' => true,
                'refused' => true,
            ], 503);
        }

        return response()->json($aiResult);
    }

    public function recommendations(Request $request): JsonResponse
    {
        $userId = (int) Auth::id();
        $topK = (int) $request->integer('top_k', 5);

        $interactions = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->selectRaw('orders.user_id, order_items.product_id, SUM(order_items.quantity) as weight')
            ->groupBy('orders.user_id', 'order_items.product_id')
            ->get()
            ->map(fn ($row) => [
                'user_id' => (int) $row->user_id,
                'product_id' => (int) $row->product_id,
                'weight' => (float) $row->weight,
            ])
            ->all();

        $aiResult = $this->aiClient->recommend($userId, $topK, 'collaborative', $interactions ?: null);
        if ($aiResult !== null) {
            $aiResult['results'] = $this->attachProductImages($aiResult['results'] ?? []);
            return response()->json($aiResult);
        }

        $fallback = Product::query()
            ->with('shop:id,name')
            ->where('is_available', true)
            ->orderByDesc('total_sold')
            ->limit($topK)
            ->get()
            ->map(fn (Product $p) => [
                'product_id' => $p->id,
                'shop_id' => $p->shop_id,
                'shop_name' => $p->shop?->name ?? '',
                'name' => $p->name,
                'price' => (float) $p->price,
                'score' => (float) $p->total_sold,
                'strategy_used' => 'sql_popularity_fallback',
            ]);

        return response()->json([
            'user_id' => $userId,
            'strategy_used' => 'sql_popularity_fallback',
            'results' => $fallback,
        ]);
    }

    public function shopInsights(): JsonResponse
    {
        $shop = Shop::where('user_id', Auth::id())->firstOrFail();

        $reviews = Review::query()
            ->where('shop_id', $shop->id)
            ->orderByDesc('id')
            ->limit(100)
            ->get(['id', 'rating', 'comment'])
            ->map(fn (Review $r) => [
                'id' => $r->id,
                'rating' => (int) $r->rating,
                'comment' => $r->comment ?? '',
            ])
            ->all();

        $aiResult = $this->aiClient->analyzeReviews($shop->id, $reviews);
        if ($aiResult === null) {
            return response()->json([
                'message' => 'AI review analytics service is currently unavailable.',
            ], 503);
        }

        $commentsById = collect($reviews)->pluck('comment', 'id');
        if (! empty($aiResult['reviews']) && is_array($aiResult['reviews'])) {
            $aiResult['reviews'] = collect($aiResult['reviews'])->map(function (array $item) use ($commentsById) {
                $item['comment'] = $commentsById[$item['review_id'] ?? 0] ?? '';

                return $item;
            })->all();
        }

        return response()->json($aiResult);
    }

    private function attachProductImages(array $results): array
    {
        if (empty($results)) {
            return $results;
        }

        $ids = collect($results)->pluck('product_id')->filter()->unique()->all();
        $images = Product::query()->whereIn('id', $ids)->pluck('image', 'id');

        return collect($results)->map(function (array $item) use ($images) {
            $raw = $images[$item['product_id'] ?? 0] ?? null;
            if ($raw) {
                $item['image'] = str_starts_with($raw, 'http')
                    ? $raw
                    : asset('storage/' . preg_replace('/^\/?(storage\/)?/', '', $raw));
            } else {
                $item['image'] = 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=500&q=80';
            }
            return $item;
        })->all();
    }
}
