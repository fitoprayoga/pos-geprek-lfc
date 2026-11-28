<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PengaturanController extends Controller
{
    /**
     * GET /pengaturan — Halaman utama pengaturan outlet & akun.
     */
    public function index()
    {
        $outlets = Outlet::withCount(['users as jumlah_kasir' => function ($q) {
            $q->where('role', 'KASIR');
        }])->orderBy('id')->get();

        $kasirs = User::where('role', 'KASIR')
            ->with('outlet')
            ->orderBy('outlet_id')
            ->orderBy('nama_lengkap')
            ->get();

        $owner = Auth::user();

        return view('owner.pengaturan', compact('outlets', 'kasirs', 'owner'));
    }

    /**
     * PUT /pengaturan/outlet/{id} — Update nama & alamat outlet.
     */
    public function updateOutlet(Request $request, $id)
    {
        $outlet = Outlet::findOrFail($id);

        $validated = $request->validate([
            'nama_outlet' => ['required', 'string', 'max:100'],
            'alamat'      => ['required', 'string', 'max:255'],
        ], [
            'nama_outlet.required' => 'Nama outlet wajib diisi.',
            'alamat.required'      => 'Alamat wajib diisi.',
        ]);

        $outlet->update($validated);

        return redirect()->route('pengaturan.index')
            ->with('success', 'Data outlet berhasil diperbarui.');
    }

    /**
     * POST /pengaturan/kasir — Tambah akun kasir baru.
     */
    public function storeKasir(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'username'     => ['required', 'string', 'max:50', 'unique:users,username'],
            'password'     => ['required', 'string', 'min:6'],
            'outlet_id'    => ['required', 'exists:outlets,id'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'username.required'     => 'Username wajib diisi.',
            'username.unique'       => 'Username sudah digunakan, pilih yang lain.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 6 karakter.',
            'outlet_id.required'    => 'Outlet wajib dipilih.',
            'outlet_id.exists'      => 'Outlet tidak valid.',
        ]);

        User::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'username'     => $validated['username'],
            'password'     => Hash::make($validated['password']),
            'outlet_id'    => $validated['outlet_id'],
            'role'         => 'KASIR',
            'status_aktif' => true,
        ]);

        return redirect()->route('pengaturan.index')
            ->with('success', 'Akun kasir berhasil ditambahkan.');
    }

    /**
     * PUT /pengaturan/kasir/{id} — Edit akun kasir.
     */
    public function updateKasir(Request $request, $id)
    {
        $kasir = User::where('role', 'KASIR')->findOrFail($id);

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'username'     => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($kasir->id)],
            'outlet_id'    => ['required', 'exists:outlets,id'],
            'password'     => ['nullable', 'string', 'min:6'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'username.required'     => 'Username wajib diisi.',
            'username.unique'       => 'Username sudah digunakan, pilih yang lain.',
            'outlet_id.required'    => 'Outlet wajib dipilih.',
            'outlet_id.exists'      => 'Outlet tidak valid.',
            'password.min'          => 'Password baru minimal 6 karakter.',
        ]);

        $updateData = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'username'     => $validated['username'],
            'outlet_id'    => $validated['outlet_id'],
        ];

        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $kasir->update($updateData);

        return redirect()->route('pengaturan.index')
            ->with('success', 'Akun kasir berhasil diperbarui.');
    }

    /**
     * PATCH /pengaturan/kasir/{id}/status — Toggle status_aktif kasir.
     */
    public function toggleStatusKasir(Request $request, $id)
    {
        $kasir = User::where('role', 'KASIR')->findOrFail($id);

        $kasir->update(['status_aktif' => ! $kasir->status_aktif]);

        $statusLabel = $kasir->status_aktif ? 'diaktifkan' : 'dinonaktifkan';

        if ($request->expectsJson()) {
            return response()->json([
                'success'      => true,
                'status_aktif' => $kasir->status_aktif,
                'message'      => "Akun {$kasir->nama_lengkap} berhasil {$statusLabel}.",
            ]);
        }

        return redirect()->route('pengaturan.index')
            ->with('success', "Akun {$kasir->nama_lengkap} berhasil {$statusLabel}.");
    }

    /**
     * PUT /pengaturan/owner/password — Ganti profil / password Owner.
     */
    public function updateOwner(Request $request)
    {
        $owner = Auth::user();

        $validated = $request->validate([
            'nama_lengkap'    => ['required', 'string', 'max:100'],
            'username'        => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($owner->id)],
            'password_lama'   => ['nullable', 'string'],
            'password_baru'   => ['nullable', 'string', 'min:6'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'username.required'     => 'Username wajib diisi.',
            'username.unique'       => 'Username sudah digunakan.',
            'password_baru.min'     => 'Password baru minimal 6 karakter.',
        ]);

        $updateData = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'username'     => $validated['username'],
        ];

        // Jika ingin ganti password, verifikasi password lama
        if (! empty($validated['password_baru'])) {
            if (empty($validated['password_lama']) || ! Hash::check($validated['password_lama'], $owner->password)) {
                return back()->withErrors([
                    'password_lama' => 'Password lama tidak sesuai.',
                ])->withInput($request->except(['password_lama', 'password_baru']));
            }
            $updateData['password'] = Hash::make($validated['password_baru']);
        }

        $owner->update($updateData);

        return redirect()->route('pengaturan.index')
            ->with('success', 'Profil Owner berhasil diperbarui.');
    }
}
