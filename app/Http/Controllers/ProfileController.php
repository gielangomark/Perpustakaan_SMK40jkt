<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\ProfilePhotoUpdateRequest; // <-- 1. IMPORT REQUEST BARU
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [ 'user' => $request->user(), ]);
    }

    /**
     * [PERBAIKAN] Method ini sekarang HANYA mengurus data TEKS.
     * Ia menggunakan ProfileUpdateRequest yang tidak memvalidasi foto.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * [PERBAIKAN] Method ini sekarang menggunakan ProfilePhotoUpdateRequest.
     */
    public function updatePhoto(ProfilePhotoUpdateRequest $request) // <-- 2. GUNAKAN REQUEST BARU
    {
        $user = $request->user();

        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }
        
        $path = $request->file('foto_profil')->store('profile-photos', 'public');
        
        $user->forceFill(['foto_profil' => $path])->save();

        return response()->json(['success' => true]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', ['password' => ['required', 'current_password'],]);
        $user = $request->user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return Redirect::to('/');
    }
}