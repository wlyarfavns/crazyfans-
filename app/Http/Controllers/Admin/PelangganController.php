<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();

        $pelanggan = Pelanggan::query()
            ->withCount('pesanan')
            ->withSum('pesanan', 'total_tagihan')
            ->when($q !== '', function ($query) use ($q) {
                $query->where('nama', 'like', '%' . $q . '%')
                    ->orWhere('nomor_telepon', 'like', '%' . $q . '%');
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pelanggan.index', compact('pelanggan', 'q'));
    }

    public function update(Request $request, Pelanggan $pelanggan): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'nomor_telepon' => ['required', 'string', 'max:30'],
        ]);

        $pelanggan->update($data);

        return back()->with('sukses', 'Data pelanggan berhasil diperbarui.');
    }
}
