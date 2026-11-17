<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index(Request $request)
    {
        $paket = null;

        $resi = trim($request->query('resi', ''));

        if ($resi !== '') {
            $paket = Paket::with([
                'riwayat' => function ($query) {
                    $query->orderBy('created_at', 'asc');
                }
            ])
                ->where('nomor_resi', $resi)
                ->first();
        }

        return view('public.tracking', compact('paket'));
    }
}
