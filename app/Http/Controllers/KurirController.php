<?php

namespace App\Http\Controllers;

use App\Models\Kurir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class KurirController extends Controller
{
    private function pastikanAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role?->nama_role === 'Admin',
            403
        );
    }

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

        $kurirs = $query->latest()->paginate(10)->withQueryString();

        return view('admin.kurir.index', compact('kurirs'));
    }

    public function create()
    {
        $this->pastikanAdmin();

        return view('admin.kurir.create');
    }

    public function store(Request $request)
    {
        $this->pastikanAdmin();

        $validated = $request->validate([
            'nama_kurir' => 'required|string|max:100',
            'telepon' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $kodeTerakhir = Kurir::orderByDesc('id')->value('kode_kurir');
        $nomor = $kodeTerakhir
            ? ((int) preg_replace('/\D/', '', $kodeTerakhir)) + 1
            : 1;

        $validated['kode_kurir'] = 'KUR-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);
        $validated['aktif'] = true;
        $validated['wajib_ganti_password'] = true;

        Kurir::create($validated);

        return redirect()
            ->route('admin.kurir.index')
            ->with('success', 'Data kurir berhasil ditambahkan.');
    }

    public function edit(Kurir $kurir)
    {
        $this->pastikanAdmin();

        return view('admin.kurir.edit', compact('kurir'));
    }

    public function update(Request $request, Kurir $kurir)
    {
        $this->pastikanAdmin();

        $validated = $request->validate([
            'nama_kurir' => 'required|string|max:100',
            'telepon' => 'required|string|max:20',
        ]);

        $kurir->update($validated);

        return redirect()
            ->route('admin.kurir.index')
            ->with('success', 'Data kurir berhasil diperbarui.');
    }

    public function destroy(Kurir $kurir)
    {
        $this->pastikanAdmin();

        $kurir->delete();

        return redirect()
            ->route('admin.kurir.index')
            ->with('success', 'Data kurir berhasil dihapus.');
    }

    public function toggleStatus(Kurir $kurir)
    {
        $this->pastikanAdmin();

        $kurir->update([
            'aktif' => !$kurir->aktif,
        ]);

        return redirect()
            ->route('admin.kurir.index')
            ->with('success', 'Status kurir berhasil diperbarui.');
    }
}
