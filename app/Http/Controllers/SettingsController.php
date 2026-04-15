<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    // Tampilkan halaman pengaturan
    public function showPasswordForm()
    {
        return view('settings.password');
    }

    // Update password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required|current_password',
            'password_baru' => 'required|min:6|same:password_konfirmasi',
            'password_konfirmasi' => 'required',
        ], [
            'password_lama.required' => 'Password lama wajib diisi',
            'password_lama.current_password' => 'Password lama tidak sesuai',
            'password_baru.required' => 'Password baru wajib diisi',
            'password_baru.min' => 'Password minimal 6 karakter',
            'password_baru.same' => 'Password baru dan konfirmasi tidak sesuai',
            'password_konfirmasi.required' => 'Konfirmasi password wajib diisi',
        ]);

        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->password_baru)
        ]);

        return redirect()->route('settings.password')->with('success', 'Password berhasil diubah');
    }
}
