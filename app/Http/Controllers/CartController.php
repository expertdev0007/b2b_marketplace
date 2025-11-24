<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        $subtotal = $cartItems->sum(function($item) {
            return $item->quantity * $item->price;
        });

        return view('cart.index', compact('cartItems', 'subtotal'));
    }

    public function getCartData()
    {
        if (!auth()->check()) {
            return response()->json([
                'items' => [], 
                'count' => 0, 
                'total' => 0
            ]);
        }

        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        $count = $cartItems->count();
        $total = $cartItems->sum(function($item) {
            return $item->quantity * $item->price;
        });

        $items = $cartItems->map(function($item) {
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'product_slug' => $item->product->slug,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'total' => $item->quantity * $item->price,
                'image' => $item->product->images && count($item->product->images) > 0 
                    ? asset('storage/' . $item->product->images[0]) 
                    : 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
            ];
        });

        return response()->json([
            'items' => $items,
            'count' => $count,
            'total' => $total
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if (!$product->isInStock()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Product is out of stock'], 400);
            }
            return back()->with('error', 'Product is out of stock');
        }

        if ($request->quantity < $product->min_order_quantity) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => "Minimum order quantity is {$product->min_order_quantity}"], 400);
            }
            return back()->with('error', "Minimum order quantity is {$product->min_order_quantity}");
        }

        $price = $product->getPriceForQuantity($request->quantity);

        $cartItem = Cart::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'product_id' => $product->id,
            ],
            [
                'quantity' => $request->quantity,
                'price' => $price,
            ]
        );

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product added to cart!',
                'cart' => $this->getCartData()->getData(true)
            ]);
        }

        return back()->with('success', 'Product added to cart!');
    }

    public function update(Request $request, Cart $cart)
    {
        $this->authorize('update', $cart);

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product = $cart->product;
        $price = $product->getPriceForQuantity($request->quantity);

        $cart->update([
            'quantity' => $request->quantity,
            'price' => $price,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Cart updated!',
                'cart' => $this->getCartData()->getData(true)
            ]);
        }

        return back()->with('success', 'Cart updated!');
    }

    public function destroy(Cart $cart)
    {
        $this->authorize('delete', $cart);
        $cart->delete();
        return back()->with('success', 'Item removed from cart!');
    }

    public function removeItem(Request $request)
    {
        $cart = Cart::where('id', $request->id)
            ->where('user_id', auth()->id())
            ->firstOrFail();
        
        $cart->delete();
        
        return $this->getCartData();
    }
}
