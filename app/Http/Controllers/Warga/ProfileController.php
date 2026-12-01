<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Support\StoredImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('warga.profile', [
            'user' => $request->user(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        //pertama ambil data user yg sedang login
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'no_whatsapp' => 'required|string|max:15',
            'alamat' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
           if ($user->foto && Storage::disk('public')->exists($user->foto)) {
            Storage::disk('public')->delete($user->foto);
           }
           $user->foto = $request->file('foto')->store('avatars', 'public');
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->no_whatsapp = $data['no_whatsapp'];
        $user->alamat = $data['alamat'];
        $user->save();

        return redirect()->route('warga.profile');
    }
        // 1. Validasi data user agar tidak asal isi
    public function updatePassword(Request $request) {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'string', 'confirmed', 'min:8'],
        ]);
        // 2. ambil data user yang login
        $user = $request->user();

        // 3. ambil password baru dari form, di hash agar aman, lalu masukin ke kolum password yg ada di tabel user

        $user->password = Hash::make($request->new_password);

        // 4.simpan perubahan ke database

        $user->save();
        return redirect()->route('profile')
            ->with('success', 'kata sandi telah diubah');
    }
}
