<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class FavoriteController extends Controller
{
    public function index()
    {
        $products = Product::query()
            ->join('favorites', 'products.id', '=', 'favorites.product_id')
            ->where('favorites.user_id', auth()->id())
            ->select('products.*')
            ->get();

        return view('favorites.index', compact('products'));
    }
public function toggleService(Service $service)
    {
        $favorite = Favorite::where([
            'user_id' => auth()->id(),
            'service_id' => $service->id,
        ])->first();

        $favorite
            ? $favorite->delete()
            : Favorite::create([
                'user_id' => auth()->id(),
                'service_id' => $service->id,
            ]);

        return back();
    }
    public function toggle($productId)
    {
        $exists = DB::table('favorites')
            ->where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->exists();

        if ($exists) {
            DB::table('favorites')
                ->where('user_id', auth()->id())
                ->where('product_id', $productId)
                ->delete();
        } else {
            DB::table('favorites')->insert([
                'user_id' => auth()->id(),
                'product_id' => $productId,
            ]);
        }

        return back();
    }
}