<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show profile page
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update profile
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        // VALIDATION (ONLY REQUIRED FIELDS)
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nim_nidn' => ['required', 'string', 'max:255', 'unique:users,nim_nidn,' . $user->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ]);

        // GUNAKAN fill() BIAR DIRTY CHECK BERFUNGSI
        $user->fill([
            'nama' => $validated['nama'],
            'nim_nidn' => $validated['nim_nidn'],
            'email' => $validated['email'],
            'nomor_telepon' => $validated['nomor_telepon'] ?? null,
        ]);

        // RESET EMAIL VERIFICATION JIKA EMAIL BERUBAH
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // PASSWORD OPTIONAL
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete account
     */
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