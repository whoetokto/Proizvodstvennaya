<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Service;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
   
    public function index()
    {
        $items = CartItem::with(['product', 'service'])
            ->where('user_id', auth()->id())
            ->get();

        $total = $items->sum(function ($item) {
            if ($item->product) {
                return $item->product->price * $item->quantity;
            }

            if ($item->service) {
                return ($item->service->price_from ?? 0) * $item->quantity;
            }

            return 0;
        });

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Product $product)
    {
        $item = CartItem::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            CartItem::create([
                'user_id'    => auth()->id(),
                'product_id' => $product->id,
                'quantity'   => 1,
                'price'      => $product->price,
            ]);
        }

        return back();
    }


    public function addService(Service $service)
    {
        $item = CartItem::where('user_id', auth()->id())
            ->where('service_id', $service->id)
            ->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            CartItem::create([
                'user_id'    => auth()->id(),
                'service_id' => $service->id,
                'quantity'   => 1,
                'price'      => $service->price_from ?? 0,
            ]);
        }

        return back()->with('success', 'Услуга добавлена в корзину');
    }

  
    public function increase(CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) abort(403);

        $cartItem->increment('quantity');
        return back();
    }

  
    public function decrease(CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) abort(403);

        if ($cartItem->quantity > 1) {
            $cartItem->decrement('quantity');
        } else {
            $cartItem->delete();
        }

        return back();
    }

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) abort(403);

        $cartItem->delete();
        return back();
    }

    public function checkout()
    {
        $items = CartItem::with(['product', 'service'])
            ->where('user_id', auth()->id())
            ->get();

        if ($items->isEmpty()) {
            return back();
        }

        DB::transaction(function () use ($items) {

            $total = $items->sum(function ($item) {
                if ($item->product) {
                    return $item->product->price * $item->quantity;
                }

                if ($item->service) {
                    return ($item->service->price_from ?? 0) * $item->quantity;
                }

                return 0;
            });

            $order = Order::create([
                'user_id'     => auth()->id(),
                'total_price'=> $total,
                'status'     => 'paid',
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id'  => $order->id,
                    'product_id'=> $item->product_id,
                    'service_id'=> $item->service_id,
                    'quantity'  => $item->quantity,
                    'price'     => $item->price,
                ]);
            }

            CartItem::where('user_id', auth()->id())->delete();
        });

        return redirect()->route('orders.index');
    }
}