<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name'        => 'required|string|max:100',
            'site_description' => 'nullable|string|max:500',
            'contact_email'    => 'nullable|email',
            'contact_phone'    => 'nullable|string|max:20',
            'contact_address'  => 'nullable|string',
            'social_instagram' => 'nullable|url',
            'social_facebook'  => 'nullable|url',
            'adoption_terms'   => 'nullable|string',
            'hero_title'       => 'nullable|string|max:255',
            'hero_subtitle'    => 'nullable|string|max:500',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // tambah validasi
        ]);

        $user = auth()->user();
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Upload avatar baru
        if ($request->hasFile('avatar')) {
            // Hapus avatar lama jika ada
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->save();

        // Update password jika diisi
        if ($request->filled('password')) {
            $request->validate([
                'password'              => 'required|min:8|confirmed',
                'password_confirmation' => 'required',
            ]);
            $user->update(['password' => bcrypt($request->password)]);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
