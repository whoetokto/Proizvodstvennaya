<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Artist;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    
    public function index()
    {
        $services = Service::where('is_active', true)
        ->latest()
        ->get();

    return view('services.index', compact('services'));
    }

    public function show(Service $service)
    {
        if (!$service->is_active) {
            abort(404);
        }

        return view('services.show', compact('service'));
    }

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
            'price_from' => 'nullable|numeric',
            'delivery_days' => 'nullable|integer',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        Service::create([
            'artist_id' => $artist->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'price_from' => $data['price_from'] ?? null,
            'delivery_days' => $data['delivery_days'] ?? null,
            'image' => $data['image'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('success', 'Услуга добавлена');
    }

   
    public function toggle(Service $service)
    {
        $artist = Artist::where('user_id', auth()->id())->first();

        if (!$artist || $service->artist_id !== $artist->id) {
            abort(403);
        }

        $service->update([
            'is_active' => !$service->is_active
        ]);

        return back();
    }
}