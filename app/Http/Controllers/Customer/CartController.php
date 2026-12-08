<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index()
    {
        $cartSession = session('cart', ['shop_id' => null, 'items' => []]);
        $items = $cartSession['items'];
        $productIds = array_keys($items);
        $products = \App\Models\Product::with('shop')->whereIn('id', $productIds)->get()->keyBy('id');

        $cartItems = collect();
        $subtotal = 0;

        foreach ($items as $pid => $qty) {
            if ($products->has($pid)) {
                $product = $products[$pid];
                $subtotal += $product->price * $qty;
                $cartItems->push((object)[
                    'id' => $pid, // Sử dụng product_id làm ID item trong views
                    'product_id' => $pid,
                    'quantity' => $qty,
                    'product' => $product,
                    'shop' => $product->shop
                ]);
            }
        }

        return view('customer.cart.index', compact('cartItems', 'subtotal'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = \App\Models\Product::findOrFail($request->product_id);
        $cart = session('cart', ['shop_id' => null, 'items' => []]);

        if ($cart['shop_id'] && $cart['shop_id'] != $product->shop_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bạn chỉ có thể đặt món tại 1 shop trong một đơn hàng!'
            ], 400);
        }

        $cart['shop_id'] = $product->shop_id;
        if (isset($cart['items'][$product->id])) {
            $cart['items'][$product->id] += $request->quantity;
        } else {
            $cart['items'][$product->id] = $request->quantity;
        }

        session(['cart' => $cart]);

        return response()->json([
            'status' => 'success',
            'message' => 'Đã thêm vào giỏ!',
            'cart_count' => array_sum($cart['items'])
        ]);
    }

    public function updateQuantity(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $cart = session('cart', ['shop_id' => null, 'items' => []]);
        
        if (isset($cart['items'][$id])) {
            $cart['items'][$id] = $request->quantity;
            session(['cart' => $cart]);
        }
        
        return back()->with('success', 'Đã cập nhật!');
    }

    public function remove($id)
    {
        $cart = session('cart', ['shop_id' => null, 'items' => []]);
        
        if (isset($cart['items'][$id])) {
            unset($cart['items'][$id]);
            if (empty($cart['items'])) {
                $cart['shop_id'] = null;
            }
            session(['cart' => $cart]);
        }
        
        return back()->with('success', 'Đã xóa món!');
    }
}
