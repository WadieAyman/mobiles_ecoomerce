<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    // جلب أو إنشاء سلة نشطة للمستخدم أو الزائر
    private function getOrCreateCart()
    {
        $sessionId = Session::getId();
        $userId = Auth::id();

        if ($userId) {
            $cart = Cart::firstOrCreate(
                ['user_id' => $userId, 'status' => 'active'],
                ['session_id' => $sessionId]
            );
        } else {
            $cart = Cart::firstOrCreate(
                ['session_id' => $sessionId, 'status' => 'active']
            );
        }

        return $cart;
    }

    // إضافة منتج للسلة
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variation_id' => 'nullable',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = $request->input('quantity', 1);
        $variationId = $request->input('variation_id');

        // تحديد السعر المناسب (من الـ variation أو سعر المنتج الرئيسي)
        $price = $product->price;

        if ($variationId) {
            $variations = is_array($product->variations) ? $product->variations : json_decode($product->variations, true) ?? [];
            $matchedVariation = collect($variations)->firstWhere('id', $variationId);

            if ($matchedVariation && isset($matchedVariation['price'])) {
                $price = $matchedVariation['price'];
            }
        }

        $cart = $this->getOrCreateCart();

        // فحص ما إذا كان العنصر بنفس الـ Variation موجود مسبقاً في السلة
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->where('variation_id', $variationId)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $quantity);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'variation_id' => $variationId,
                'quantity' => $quantity,
                'price' => $price,
            ]);
        }

        return action('createOrderFromCart()', $cart);
        // return redirect()->back()->with('success', 'تمت إضافة المنتج إلى السلة بنجاح!');
    }

    // عرض محتويات السلة
    public function index()
    {
        $cart = $this->getOrCreateCart();
        $cart->load('items.product');

        return view('cart.index', compact('cart'));
    }


    public function createOrderFromCart(Request $request, Cart $cart)
    {
        return DB::transaction(function () use ($request, $cart) {
            // 1. إنشاء الطلب الأساسي
            $order = Order::create([
                'user_id' => $cart->user_id,
                'total_amount' => $cart->total,
            ]);

            // 2. نسخ عناصر السلة إلى جدول عناصر الطلب
            foreach ($cart->items as $item) {
                // استخراج صفات الـ variation المخزنة
                $variationAttrs = null;
                if ($item->variation_id && $item->product->variations) {
                    $variations = is_array($item->product->variations)
                        ? $item->product->variations
                        : json_decode($item->product->variations, true);

                    $matched = collect($variations)->firstWhere('id', $item->variation_id);
                    $variationAttrs = $matched['attributes'] ?? null;
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->title,
                    'variation_id' => $item->variation_id,
                    'variation_attributes' => $variationAttrs,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'total_amount' => $item->price * $item->quantity,
                ]);
            }

            return $order;
        });
    }
}
