<?php

namespace App\Http\Controllers\Artist;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Service;

class ItemController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        
        $artist = $user->artist;

        if (!$artist && $user->role === 'artist') {
            $artist = \App\Models\Artist::create([
                'user_id' => $user->id
            ]);
        }

$products = Product::where('artist_id', $artist->id)
    ->where('is_active', true)
    ->get();

$services = Service::where('artist_id', $artist->id)
    ->where('is_active', true)
    ->get();

        return view('artist.items', compact('products', 'services'));
    }
}