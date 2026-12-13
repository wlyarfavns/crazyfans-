<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LamaranKerja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LamaranController extends Controller
{
    public function index(): View
    {
        $status = request()->string('status')->trim()->toString();

        $query = LamaranKerja::query()
            ->with('lowongan')
            ->latest();

        if ($status !== '' && in_array($status, ['baru', 'ditinjau', 'interview', 'diterima', 'ditolak'], true)) {
            $query->where('status', $status);
        }

        $lamaran = $query->paginate(15)->withQueryString();

        return view('admin.lamaran.index', compact('lamaran', 'status'));
    }

    public function updateStatus(Request $request, LamaranKerja $lamaran): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,ditinjau,interview,diterima,ditolak'],
        ]);

        $lamaran->update(['status' => $validated['status']]);

        return back()->with('sukses', 'Status lamaran ' . $lamaran->nama_lengkap . ' diperbarui menjadi ' . strtoupper($validated['status']) . '.');
    }

    public function destroy(LamaranKerja $lamaran): RedirectResponse
    {
        $nama = $lamaran->nama_lengkap;
        $lamaran->delete();

        return back()->with('sukses', 'Lamaran ' . $nama . ' berhasil dihapus.');
    }
}
