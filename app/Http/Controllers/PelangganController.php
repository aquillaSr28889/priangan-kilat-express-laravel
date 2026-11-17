<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    private function pastikanAdmin(): void
    {
        abort_unless(
            auth()->check() &&
            auth()->user()->role?->nama_role === 'Admin',
            403
        );
    }

    public function index(Request $request)
    {
        $this->pastikanAdmin();

        $cari = $request->query('cari');

        $pelanggans = Pelanggan::query()
            ->when($cari, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nama_pelanggan', 'like', "%{$cari}%")
                      ->orWhere('telepon', 'like', "%{$cari}%")
                      ->orWhere('alamat', 'like', "%{$cari}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pelanggan.index', compact(
            'pelanggans',
            'cari'
        ));
    }

    public function create()
    {
        $this->pastikanAdmin();

        return view('admin.pelanggan.create');
    }

    public function store(Request $request)
    {
        $this->pastikanAdmin();

        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        Pelanggan::create($validated);

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        $this->pastikanAdmin();

        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $this->pastikanAdmin();

        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        $pelanggan->update($validated);

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $this->pastikanAdmin();

        $pelanggan->delete();

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
