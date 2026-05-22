<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Artist;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();

        $artist = Artist::where('user_id', $user->id)->first();

        if (!$artist) {
            abort(403, 'Вы не художник');
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'type' => 'required|in:physical,digital',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'artist_id' => $artist->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'type' => $data['type'],
            'image' => $data['image'] ?? null,
        ]);

        return back()->with('success', 'Товар добавлен');
    }

    public function toggle(Product $product)
    {
        $user = Auth::user();

        $artist = Artist::where('user_id', $user->id)->first();

        if (!$artist || $product->artist_id !== $artist->id) {
            abort(403);
        }

        $product->update([
            'is_active' => !$product->is_active
        ]);

        return back();
    }
}