<?php

namespace App\Http\Controllers;

use App\Models\Kurir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KurirController extends Controller
{
    /**
     * Memastikan hanya Admin yang dapat mengakses fitur kurir.
     */
    private function pastikanAdmin(): void
    {
        abort_unless(
            Auth::check() &&
            Auth::user()->role?->nama_role === 'Admin',
            403,
            'Akses hanya untuk Admin.'
        );
    }

    /**
     * Menampilkan daftar kurir.
     */
    public function index(Request $request)
    {
        $this->pastikanAdmin();

        $query = Kurir::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kode_kurir', 'like', "%{$cari}%")
                    ->orWhere('nama_kurir', 'like', "%{$cari}%")
                    ->orWhere('telepon', 'like', "%{$cari}%");
            });
        }

        $kurirs = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.kurir.index', compact('kurirs'));
    }

    /**
     * Menampilkan halaman tambah kurir.
     */
    public function create()
    {
        $this->pastikanAdmin();

        return view('admin.kurir.create');
    }

    /**
     * Menyimpan data kurir baru.
     */
    public function store(Request $request)
    {
        $this->pastikanAdmin();

        $validated = $request->validate([
            'nama_kurir' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Mengambil kode kurir terakhir.
        $kodeTerakhir = Kurir::orderByDesc('id')
            ->value('kode_kurir');

        // Menghitung nomor kode kurir berikutnya.
        if ($kodeTerakhir) {
            $nomor = (int) preg_replace('/\D/', '', $kodeTerakhir);
            $nomor++;
        } else {
            $nomor = 1;
        }

        // Membuat kode kurir otomatis.
        $validated['kode_kurir'] = 'KUR-' . str_pad(
            $nomor,
            3,
            '0',
            STR_PAD_LEFT
        );

        $validated['aktif'] = true;
        $validated['wajib_ganti_password'] = true;

        // Password otomatis di-hash oleh cast Model Kurir.
        Kurir::create($validated);

        return redirect()
            ->route('admin.kurir.index')
            ->with('success', 'Data kurir berhasil ditambahkan.');
    }

    /**
     * Menampilkan halaman edit kurir.
     */
    public function edit(Kurir $kurir)
    {
        $this->pastikanAdmin();

        return view('admin.kurir.edit', compact('kurir'));
    }

    /**
     * Memperbarui data kurir.
     */
    public function update(Request $request, Kurir $kurir)
    {
        $this->pastikanAdmin();

        $validated = $request->validate([
            'nama_kurir' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'max:20'],
        ]);

        $kurir->update($validated);

        return redirect()
            ->route('admin.kurir.index')
            ->with('success', 'Data kurir berhasil diperbarui.');
    }

    /**
     * Reset password kurir oleh Admin.
     */
    public function resetPassword(Kurir $kurir)
    {
        $this->pastikanAdmin();

        // Membuat password sementara secara otomatis.
        $passwordSementara = Str::random(12);

        // Password otomatis di-hash oleh cast Model Kurir.
        $kurir->password = $passwordSementara;
        $kurir->wajib_ganti_password = true;
        $kurir->save();

        // Menghapus seluruh token API lama milik kurir.
        $kurir->tokens()->delete();

        return redirect()
            ->route('admin.kurir.edit', $kurir->id)
            ->with('success', 'Password kurir berhasil direset.')
            ->with('temporary_password', $passwordSementara);
    }

    /**
     * Menghapus data kurir.
     */
    public function destroy(Kurir $kurir)
    {
        $this->pastikanAdmin();

        // Mencegah penghapusan kurir yang masih memiliki paket.
        if ($kurir->pakets()->exists()) {
            return back()->with(
                'error',
                'Kurir tidak dapat dihapus karena masih memiliki data paket. Nonaktifkan akun jika tidak digunakan.'
            );
        }

        // Mencegah penghapusan kurir yang masih memiliki setoran COD.
        if ($kurir->setoranCODs()->exists()) {
            return back()->with(
                'error',
                'Kurir tidak dapat dihapus karena masih memiliki riwayat setoran COD.'
            );
        }

        $kurir->tokens()->delete();
        $kurir->delete();

        return redirect()
            ->route('admin.kurir.index')
            ->with('success', 'Data kurir berhasil dihapus.');
    }

    /**
     * Mengaktifkan atau menonaktifkan akun kurir.
     */
    public function toggleStatus(Kurir $kurir)
    {
        $this->pastikanAdmin();

        $statusBaru = !$kurir->aktif;

        $kurir->update([
            'aktif' => $statusBaru,
        ]);

        // Jika akun dinonaktifkan, cabut seluruh token API.
        if (!$statusBaru) {
            $kurir->tokens()->delete();
        }

        return redirect()
            ->route('admin.kurir.index')
            ->with('success', 'Status kurir berhasil diperbarui.');
    }
}
