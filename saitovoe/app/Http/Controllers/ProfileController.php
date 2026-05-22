<?php

namespace App\Http\Controllers;
use App\Models\Profile;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
   
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }


     public function update(Request $request)
{
    $user = auth()->user();

    $request->validate([
        'username'    => 'nullable|min:3|max:20|unique:users,username,' . $user->id,
        'avatar'      => 'nullable|image|max:2048',
        'social_link' => 'nullable|string|max:255',
    ]);


    if ($request->filled('username')) {
        $user->username = $request->username;
        $user->save();
    }


    $profileData = [];

    if ($request->hasFile('avatar')) {
        $profileData['avatar'] = $request->file('avatar')
            ->store('avatars', 'public');
    }

    if ($request->filled('social_link')) {
        $profileData['social_link'] = $request->social_link;
    }

  
    if (!empty($profileData)) {
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            $profileData
        );
    }

    return back()->with('success', 'Профиль обновлён');
}


    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
