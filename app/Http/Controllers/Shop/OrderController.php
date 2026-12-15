<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Get shop for authenticated user
     */
    private function getShop()
    {
        $shop = Shop::where('user_id', Auth::id())->first();
        if (!$shop) {
            abort(403, 'Unauthorized');
        }
        return $shop;
    }

    /**
     * Display a listing of orders
     */
    public function index()
    {
        $shop = $this->getShop();
        $orders = $shop->orders()->with('items.product')->paginate(15);

        return view('shop.orders.index', compact('shop', 'orders'));
    }

    /**
     * Display the specified order
     */
    public function show(Order $order)
    {
        $shop = $this->getShop();

        if ($order->shop_id !== $shop->id) {
            abort(403, 'Unauthorized');
        }

        $order->load('items.product');

        return view('shop.orders.show', compact('shop', 'order'));
    }

    /**
     * Show the form for editing the order
     */
    public function edit(Order $order)
    {
        $shop = $this->getShop();

        if ($order->shop_id !== $shop->id) {
            abort(403, 'Unauthorized');
        }

        $order->load('items.product');

        return view('shop.orders.edit', compact('shop', 'order'));
    }

    /**
     * Update the specified order
     */
    public function update(Request $request, Order $order)
    {
        $shop = $this->getShop();

        if ($order->shop_id !== $shop->id) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,delivering,delivered,cancelled',
        ]);

        if ($validated['status'] === 'delivered' && $order->status !== 'delivered') {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('total_sold', $item->quantity);
                }
            }
        }

        $order->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('shop.orders.show', $order)->with('success', 'Đơn hàng đã được cập nhật!');
    }

    /**
     * Delete the specified order
     */
    public function destroy(Order $order)
    {
        $shop = $this->getShop();

        if ($order->shop_id !== $shop->id) {
            abort(403, 'Unauthorized');
        }

        $order->delete();

        return redirect()->route('shop.orders.index')->with('success', 'Đơn hàng đã được xóa!');
    }
}
