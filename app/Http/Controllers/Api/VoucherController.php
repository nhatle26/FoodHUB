<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Models\Voucher;
use App\Services\VoucherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class VoucherController extends Controller
{
    public function __construct(
        protected VoucherService $voucherService
    ) {}

    public function index(Request $request, Shop $shop): JsonResponse
    {
        $includeInactive = $request->boolean('include_inactive');

        $vouchers = Voucher::query()
            ->where('shop_id', $shop->id)
            ->when(! $includeInactive, fn ($query) => $query->where('is_active', true))
            ->orderByDesc('is_active')
            ->orderBy('expires_at')
            ->get()
            ->map(fn (Voucher $voucher) => $this->voucherService->serializeVoucher($voucher))
            ->values();

        return response()->json([
            'shop' => [
                'id' => $shop->id,
                'name' => $shop->name,
            ],
            'data' => $vouchers,
        ]);
    }

    public function preview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'shop_id' => ['required', 'integer', 'exists:shops,id'],
            'voucher_code' => ['required', 'string', 'max:30'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $user = auth()->user();

        if (! $user) {
            throw ValidationException::withMessages([
                'user_id' => 'Can dang nhap de xem truoc voucher.',
            ]);
        }

        $orderDraft = $this->voucherService->buildCartSummary(
            (int) $validated['shop_id'],
            $validated['items']
        );

        $shippingFee = 15000;
        $context = [
            'is_student_verified' => (bool) ($user->is_student_verified ?? false),
        ];

        $quote = $this->voucherService->preview(
            $validated['voucher_code'],
            (int) $validated['shop_id'],
            (int) $user->id,
            $orderDraft,
            $shippingFee,
            $context
        );

        return response()->json($quote);
    }
}
