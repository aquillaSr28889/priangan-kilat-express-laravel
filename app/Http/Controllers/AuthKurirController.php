<?php

namespace App\Http\Controllers;

use App\Models\Kurir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthKurirController extends Controller
{
    /**
     * Login khusus aplikasi Android Kurir.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'kode_kurir' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $kurir = Kurir::where(
            'kode_kurir',
            $validated['kode_kurir']
        )->first();

        if (!$kurir || !Hash::check($validated['password'], $kurir->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode kurir atau password salah.',
            ], 401);
        }

        if (!$kurir->aktif) {
            return response()->json([
                'success' => false,
                'message' => 'Akun kurir sedang tidak aktif.',
            ], 403);
        }

        // Hapus token lama agar sesi login tidak menumpuk.
        $kurir->tokens()->delete();

        // Buat token baru untuk aplikasi Android.
        $token = $kurir->createToken('pke-kurir-android')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'token' => $token,
            'wajib_ganti_password' => (bool) $kurir->wajib_ganti_password,
            'kurir' => [
                'id' => $kurir->id,
                'kode_kurir' => $kurir->kode_kurir,
                'nama_kurir' => $kurir->nama_kurir,
                'telepon' => $kurir->telepon,
            ],
        ]);
    }

    /**
     * Mengganti password kurir melalui aplikasi Android.
     */
    public function gantiPassword(Request $request)
    {
        $kurir = $request->user();

        if (!$kurir instanceof Kurir) {
            return response()->json([
                'success' => false,
                'message' => 'Akses hanya untuk akun kurir.',
            ], 403);
        }

        if (!$kurir->aktif) {
            return response()->json([
                'success' => false,
                'message' => 'Akun kurir sedang tidak aktif.',
            ], 403);
        }

        $validated = $request->validate([
            'password_lama' => ['required', 'string'],
            'password_baru' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak sama.',
        ]);

        if (!Hash::check($validated['password_lama'], $kurir->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password lama tidak sesuai.',
            ], 422);
        }

        if (Hash::check($validated['password_baru'], $kurir->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password baru harus berbeda dari password lama.',
            ], 422);
        }

        // Simpan password baru ke database.
        $kurir->password = $validated['password_baru'];
        $kurir->wajib_ganti_password = false;
        $kurir->save();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diperbarui.',
            'wajib_ganti_password' => false,
        ]);
    }

    /**
     * Logout aplikasi Android Kurir.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }
}
