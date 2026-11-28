@extends('layouts.owner')

@section('title', 'Pengaturan Outlet & Akun')
@section('page_title', 'Pengaturan')
@section('page_subtitle', 'Kelola outlet, akun kasir, dan profil Owner')

@section('content')
    <div class="max-w-5xl mx-auto space-y-4 pb-24 md:pb-8">

        {{-- Flash Toast (Server-side) --}}
        @if (session('success'))
            <div id="server-success-toast" class="hidden" data-message="{{ session('success') }}"></div>
        @endif

        {{-- Validasi Error Global (dari redirect back) --}}
        @if ($errors->any() && !$errors->hasBag('modalOwner') && !$errors->hasBag('modalKasir'))
            <div class="bg-red-50 border border-red-200 rounded-2xl px-4 py-3 text-sm text-red-700">
                <p class="font-bold mb-1">Terdapat kesalahan:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ── 2 Pill Tab Navigasi ─────────────────────────────────── --}}
        <div class="grid grid-cols-2 gap-1 bg-stone-100 rounded-2xl p-1" role="tablist" aria-label="Navigasi Pengaturan">
            <button type="button" id="tab-btn-akun" role="tab" aria-selected="true" data-tab="akun"
                class="peng-tab-btn px-3 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all cursor-pointer bg-[#DC2626] text-white shadow-sm">
                Akun Kasir &amp; Owner
            </button>
            <button type="button" id="tab-btn-outlet" role="tab" aria-selected="false" data-tab="outlet"
                class="peng-tab-btn px-3 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition-all cursor-pointer text-stone-600 hover:text-stone-900">
                Data Outlet
            </button>
        </div>

        {{-- ═══════════════════════════════════════════════════════════
             TAB 1 — AKUN KASIR & OWNER
        ════════════════════════════════════════════════════════════ --}}
        <div id="tab-panel-akun" class="space-y-4">

            {{-- ── Kartu Akun Owner ─────────────────────────────────── --}}
            <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-4 sm:p-5">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="h-11 w-11 rounded-full bg-gradient-to-br from-[#DC2626] to-[#B91C1C] text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-extrabold text-stone-900 truncate">{{ $owner->nama_lengkap }}</p>
                            <p class="text-xs text-stone-500 truncate">{{ '@' . $owner->username }} &bull; <span class="text-[#DC2626] font-bold">OWNER</span></p>
                        </div>
                    </div>
                    <button type="button" data-open-modal="modal-owner"
                        class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-stone-100 hover:bg-red-50 hover:text-[#DC2626] text-xs font-bold text-stone-700 transition-colors cursor-pointer min-h-[36px]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                        </svg>
                        Edit Profil / Sandi
                    </button>
                </div>
            </div>

            {{-- ── Daftar Kasir + Tombol Tambah ─────────────────────── --}}
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm font-extrabold text-stone-800">Daftar Akun Kasir</h2>
                <button type="button" data-open-modal="modal-kasir-tambah"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#DC2626] hover:bg-[#B91C1C] text-white text-xs font-bold shadow-sm transition-colors cursor-pointer min-h-[36px]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Akun Kasir
                </button>
            </div>

            {{-- Kartu Kasir --}}
            @forelse ($kasirs as $kasir)
                <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-4 flex items-start gap-3"
                    id="kasir-card-{{ $kasir->id }}">
                    {{-- Avatar / Inisial --}}
                    <div class="h-10 w-10 rounded-full bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 font-bold text-sm">
                        {{ mb_strtoupper(mb_substr($kasir->nama_lengkap, 0, 1)) }}
                    </div>
                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <p class="text-sm font-bold text-stone-900 truncate">{{ $kasir->nama_lengkap }}</p>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-stone-100 text-stone-600">
                                {{ $kasir->outlet?->nama_outlet ?? 'Belum ada outlet' }}
                            </span>
                        </div>
                        <p class="text-xs text-stone-500 mt-0.5">{{ '@' . $kasir->username }}</p>

                        {{-- Toggle Status --}}
                        <div class="flex items-center gap-2 mt-2.5 flex-wrap">
                            <button type="button"
                                data-kasir-id="{{ $kasir->id }}"
                                data-kasir-nama="{{ $kasir->nama_lengkap }}"
                                onclick="toggleKasirStatus({{ $kasir->id }}, this)"
                                class="toggle-status-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold transition-colors cursor-pointer min-h-[30px]
                                    {{ $kasir->status_aktif
                                        ? 'bg-emerald-50 text-emerald-700 hover:bg-red-50 hover:text-[#DC2626]'
                                        : 'bg-red-50 text-[#DC2626] hover:bg-emerald-50 hover:text-emerald-700' }}"
                                data-status="{{ $kasir->status_aktif ? '1' : '0' }}"
                                aria-label="Toggle status akun {{ $kasir->nama_lengkap }}">
                                <span class="status-dot h-1.5 w-1.5 rounded-full {{ $kasir->status_aktif ? 'bg-emerald-500' : 'bg-[#DC2626]' }}"></span>
                                <span class="status-label">{{ $kasir->status_aktif ? 'Aktif' : 'Nonaktif' }}</span>
                            </button>

                            <button type="button"
                                data-open-modal="modal-kasir-edit"
                                data-kasir-id="{{ $kasir->id }}"
                                data-kasir-nama="{{ $kasir->nama_lengkap }}"
                                data-kasir-username="{{ $kasir->username }}"
                                data-kasir-outlet="{{ $kasir->outlet_id }}"
                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[11px] font-bold bg-stone-100 hover:bg-red-50 hover:text-[#DC2626] text-stone-700 transition-colors cursor-pointer min-h-[30px]">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                                </svg>
                                Edit / Reset Sandi
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-stone-100 p-8 text-center shadow-sm">
                    <div class="mx-auto h-12 w-12 rounded-2xl bg-stone-50 text-stone-400 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-stone-700">Belum ada akun kasir</p>
                    <p class="text-xs text-stone-500 mt-1">Tambahkan akun kasir baru dengan tombol di atas.</p>
                </div>
            @endforelse

        </div>{{-- /tab-panel-akun --}}


        {{-- ═══════════════════════════════════════════════════════════
             TAB 2 — DATA OUTLET
        ════════════════════════════════════════════════════════════ --}}
        <div id="tab-panel-outlet" class="hidden space-y-4">

            <p class="text-xs text-stone-500">Perubahan nama outlet akan otomatis tampil di header POS dan struk kasir.</p>

            @forelse ($outlets as $outlet)
                <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-4 sm:p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h2 class="text-sm font-extrabold text-stone-900 truncate">{{ $outlet->nama_outlet }}</h2>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-stone-100 text-stone-600">
                                    {{ $outlet->jumlah_kasir }} kasir
                                </span>
                            </div>
                            <p class="text-xs text-stone-500 mt-1 leading-relaxed">{{ $outlet->alamat ?: '—' }}</p>
                        </div>
                        <button type="button"
                            data-open-modal="modal-outlet-edit"
                            data-outlet-id="{{ $outlet->id }}"
                            data-outlet-nama="{{ $outlet->nama_outlet }}"
                            data-outlet-alamat="{{ $outlet->alamat }}"
                            class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-stone-100 hover:bg-red-50 hover:text-[#DC2626] text-xs font-bold text-stone-700 transition-colors cursor-pointer min-h-[36px]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                            </svg>
                            Edit Outlet
                        </button>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-stone-100 p-8 text-center shadow-sm">
                    <p class="text-sm font-bold text-stone-700">Belum ada data outlet.</p>
                </div>
            @endforelse

        </div>{{-- /tab-panel-outlet --}}

    </div>
@endsection


@push('modals')

    {{-- ════════════════════════════════════════════════════════════
         MODAL: Edit Profil / Sandi Owner
    ═════════════════════════════════════════════════════════════ --}}
    <div id="modal-owner" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="modal-owner-title">
        <div class="fixed inset-0 bg-stone-900/50 backdrop-blur-[2px]" data-close-modal="modal-owner"></div>
        <div class="fixed inset-0 flex items-end md:items-center justify-center p-0 md:p-4 pointer-events-none">
            <div class="pointer-events-auto w-full md:max-w-md bg-white rounded-t-3xl md:rounded-2xl shadow-2xl border border-stone-100 p-5 sm:p-6 max-h-[92vh] overflow-y-auto">
                <div class="w-10 h-1 rounded-full bg-stone-200 mx-auto mb-3 md:hidden"></div>
                <div class="flex items-center justify-between gap-3 mb-5">
                    <h2 id="modal-owner-title" class="text-base font-extrabold text-stone-900">Edit Profil &amp; Sandi Owner</h2>
                    <button type="button" data-close-modal="modal-owner"
                        class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-600 transition-colors cursor-pointer" aria-label="Tutup modal">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Error bag khusus modal owner --}}
                @if ($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 rounded-xl px-4 py-3 text-sm text-red-700" id="owner-modal-errors">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('pengaturan.owner.password') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="owner-nama" class="block text-xs font-semibold text-stone-600 mb-1.5">Nama Lengkap</label>
                        <input type="text" id="owner-nama" name="nama_lengkap" required maxlength="100"
                            value="{{ old('nama_lengkap', $owner->nama_lengkap) }}"
                            class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm font-medium text-stone-900 placeholder-stone-400 focus:border-[#DC2626] focus:outline-none focus:ring-2 focus:ring-red-100">
                    </div>

                    <div>
                        <label for="owner-username" class="block text-xs font-semibold text-stone-600 mb-1.5">Username</label>
                        <input type="text" id="owner-username" name="username" required maxlength="50"
                            value="{{ old('username', $owner->username) }}"
                            class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm font-medium text-stone-900 placeholder-stone-400 focus:border-[#DC2626] focus:outline-none focus:ring-2 focus:ring-red-100">
                    </div>

                    <div class="border-t border-stone-100 pt-4">
                        <p class="text-xs font-semibold text-stone-500 mb-3">Ganti Password (opsional — isi jika ingin mengubah)</p>
                        <div class="space-y-3">
                            <div>
                                <label for="owner-password-lama" class="block text-xs font-semibold text-stone-600 mb-1.5">Password Lama</label>
                                <input type="password" id="owner-password-lama" name="password_lama" maxlength="100"
                                    autocomplete="current-password"
                                    class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm font-medium text-stone-900 placeholder-stone-400 focus:border-[#DC2626] focus:outline-none focus:ring-2 focus:ring-red-100"
                                    placeholder="Masukkan password lama">
                                @error('password_lama')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="owner-password-baru" class="block text-xs font-semibold text-stone-600 mb-1.5">Password Baru (min. 6 karakter)</label>
                                <input type="password" id="owner-password-baru" name="password_baru" maxlength="100"
                                    autocomplete="new-password"
                                    class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm font-medium text-stone-900 placeholder-stone-400 focus:border-[#DC2626] focus:outline-none focus:ring-2 focus:ring-red-100"
                                    placeholder="Password baru">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-2">
                        <button type="button" data-close-modal="modal-owner"
                            class="w-full py-3 px-4 rounded-xl bg-white border border-stone-200 text-sm font-bold text-stone-700 hover:bg-stone-50 transition-colors cursor-pointer min-h-[44px]">
                            Batal
                        </button>
                        <button type="submit"
                            class="w-full py-3 px-4 rounded-xl bg-[#DC2626] hover:bg-[#B91C1C] text-sm font-bold text-white shadow-sm transition-colors cursor-pointer min-h-[44px]">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- ════════════════════════════════════════════════════════════
         MODAL: Tambah Akun Kasir
    ═════════════════════════════════════════════════════════════ --}}
    <div id="modal-kasir-tambah" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="modal-kasir-tambah-title">
        <div class="fixed inset-0 bg-stone-900/50 backdrop-blur-[2px]" data-close-modal="modal-kasir-tambah"></div>
        <div class="fixed inset-0 flex items-end md:items-center justify-center p-0 md:p-4 pointer-events-none">
            <div class="pointer-events-auto w-full md:max-w-md bg-white rounded-t-3xl md:rounded-2xl shadow-2xl border border-stone-100 p-5 sm:p-6 max-h-[92vh] overflow-y-auto">
                <div class="w-10 h-1 rounded-full bg-stone-200 mx-auto mb-3 md:hidden"></div>
                <div class="flex items-center justify-between gap-3 mb-5">
                    <h2 id="modal-kasir-tambah-title" class="text-base font-extrabold text-stone-900">Tambah Akun Kasir</h2>
                    <button type="button" data-close-modal="modal-kasir-tambah"
                        class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-600 transition-colors cursor-pointer" aria-label="Tutup modal">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('pengaturan.kasir.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="kasir-tambah-nama" class="block text-xs font-semibold text-stone-600 mb-1.5">Nama Lengkap</label>
                        <input type="text" id="kasir-tambah-nama" name="nama_lengkap" required maxlength="100"
                            value="{{ old('nama_lengkap') }}"
                            class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm font-medium text-stone-900 placeholder-stone-400 focus:border-[#DC2626] focus:outline-none focus:ring-2 focus:ring-red-100"
                            placeholder="Nama kasir">
                    </div>

                    <div>
                        <label for="kasir-tambah-username" class="block text-xs font-semibold text-stone-600 mb-1.5">Username</label>
                        <input type="text" id="kasir-tambah-username" name="username" required maxlength="50"
                            value="{{ old('username') }}"
                            class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm font-medium text-stone-900 placeholder-stone-400 focus:border-[#DC2626] focus:outline-none focus:ring-2 focus:ring-red-100"
                            placeholder="Contoh: kasir_cikarang">
                    </div>

                    <div>
                        <label for="kasir-tambah-password" class="block text-xs font-semibold text-stone-600 mb-1.5">Password (min. 6 karakter)</label>
                        <input type="password" id="kasir-tambah-password" name="password" required maxlength="100"
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm font-medium text-stone-900 placeholder-stone-400 focus:border-[#DC2626] focus:outline-none focus:ring-2 focus:ring-red-100"
                            placeholder="Password kasir">
                    </div>

                    <div>
                        <label for="kasir-tambah-outlet" class="block text-xs font-semibold text-stone-600 mb-1.5">Outlet / Cabang</label>
                        <div class="relative">
                            <select id="kasir-tambah-outlet" name="outlet_id" required
                                class="w-full appearance-none rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 pr-9 text-sm font-medium text-stone-900 focus:border-[#DC2626] focus:outline-none focus:ring-2 focus:ring-red-100">
                                <option value="">Pilih Outlet</option>
                                @foreach ($outlets as $outlet)
                                    <option value="{{ $outlet->id }}" @selected(old('outlet_id') == $outlet->id)>{{ $outlet->nama_outlet }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-2">
                        <button type="button" data-close-modal="modal-kasir-tambah"
                            class="w-full py-3 px-4 rounded-xl bg-white border border-stone-200 text-sm font-bold text-stone-700 hover:bg-stone-50 transition-colors cursor-pointer min-h-[44px]">
                            Batal
                        </button>
                        <button type="submit"
                            class="w-full py-3 px-4 rounded-xl bg-[#DC2626] hover:bg-[#B91C1C] text-sm font-bold text-white shadow-sm transition-colors cursor-pointer min-h-[44px]">
                            Tambahkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- ════════════════════════════════════════════════════════════
         MODAL: Edit Akun Kasir / Reset Sandi
    ═════════════════════════════════════════════════════════════ --}}
    <div id="modal-kasir-edit" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="modal-kasir-edit-title">
        <div class="fixed inset-0 bg-stone-900/50 backdrop-blur-[2px]" data-close-modal="modal-kasir-edit"></div>
        <div class="fixed inset-0 flex items-end md:items-center justify-center p-0 md:p-4 pointer-events-none">
            <div class="pointer-events-auto w-full md:max-w-md bg-white rounded-t-3xl md:rounded-2xl shadow-2xl border border-stone-100 p-5 sm:p-6 max-h-[92vh] overflow-y-auto">
                <div class="w-10 h-1 rounded-full bg-stone-200 mx-auto mb-3 md:hidden"></div>
                <div class="flex items-center justify-between gap-3 mb-5">
                    <h2 id="modal-kasir-edit-title" class="text-base font-extrabold text-stone-900">Edit Akun Kasir</h2>
                    <button type="button" data-close-modal="modal-kasir-edit"
                        class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-600 transition-colors cursor-pointer" aria-label="Tutup modal">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form id="form-kasir-edit" method="POST" action="" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit-kasir-id" name="_kasir_id" value="">

                    <div>
                        <label for="kasir-edit-nama" class="block text-xs font-semibold text-stone-600 mb-1.5">Nama Lengkap</label>
                        <input type="text" id="kasir-edit-nama" name="nama_lengkap" required maxlength="100"
                            class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm font-medium text-stone-900 placeholder-stone-400 focus:border-[#DC2626] focus:outline-none focus:ring-2 focus:ring-red-100">
                    </div>

                    <div>
                        <label for="kasir-edit-username" class="block text-xs font-semibold text-stone-600 mb-1.5">Username</label>
                        <input type="text" id="kasir-edit-username" name="username" required maxlength="50"
                            class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm font-medium text-stone-900 placeholder-stone-400 focus:border-[#DC2626] focus:outline-none focus:ring-2 focus:ring-red-100">
                    </div>

                    <div>
                        <label for="kasir-edit-outlet" class="block text-xs font-semibold text-stone-600 mb-1.5">Outlet / Cabang</label>
                        <div class="relative">
                            <select id="kasir-edit-outlet" name="outlet_id" required
                                class="w-full appearance-none rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 pr-9 text-sm font-medium text-stone-900 focus:border-[#DC2626] focus:outline-none focus:ring-2 focus:ring-red-100">
                                @foreach ($outlets as $outlet)
                                    <option value="{{ $outlet->id }}">{{ $outlet->nama_outlet }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                    </div>

                    <div class="border-t border-stone-100 pt-4">
                        <p class="text-xs font-semibold text-stone-500 mb-3">Reset Password (opsional — kosongkan jika tidak ingin mengubah)</p>
                        <div>
                            <label for="kasir-edit-password" class="block text-xs font-semibold text-stone-600 mb-1.5">Password Baru (min. 6 karakter)</label>
                            <input type="password" id="kasir-edit-password" name="password" maxlength="100"
                                autocomplete="new-password"
                                class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm font-medium text-stone-900 placeholder-stone-400 focus:border-[#DC2626] focus:outline-none focus:ring-2 focus:ring-red-100"
                                placeholder="Kosongkan jika tidak diubah">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-2">
                        <button type="button" data-close-modal="modal-kasir-edit"
                            class="w-full py-3 px-4 rounded-xl bg-white border border-stone-200 text-sm font-bold text-stone-700 hover:bg-stone-50 transition-colors cursor-pointer min-h-[44px]">
                            Batal
                        </button>
                        <button type="submit"
                            class="w-full py-3 px-4 rounded-xl bg-[#DC2626] hover:bg-[#B91C1C] text-sm font-bold text-white shadow-sm transition-colors cursor-pointer min-h-[44px]">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- ════════════════════════════════════════════════════════════
         MODAL: Edit Outlet
    ═════════════════════════════════════════════════════════════ --}}
    <div id="modal-outlet-edit" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="modal-outlet-edit-title">
        <div class="fixed inset-0 bg-stone-900/50 backdrop-blur-[2px]" data-close-modal="modal-outlet-edit"></div>
        <div class="fixed inset-0 flex items-end md:items-center justify-center p-0 md:p-4 pointer-events-none">
            <div class="pointer-events-auto w-full md:max-w-md bg-white rounded-t-3xl md:rounded-2xl shadow-2xl border border-stone-100 p-5 sm:p-6 max-h-[92vh] overflow-y-auto">
                <div class="w-10 h-1 rounded-full bg-stone-200 mx-auto mb-3 md:hidden"></div>
                <div class="flex items-center justify-between gap-3 mb-5">
                    <h2 id="modal-outlet-edit-title" class="text-base font-extrabold text-stone-900">Edit Data Outlet</h2>
                    <button type="button" data-close-modal="modal-outlet-edit"
                        class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-600 transition-colors cursor-pointer" aria-label="Tutup modal">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="mb-4 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2.5 text-xs text-amber-800 font-medium flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                    Perubahan nama outlet akan langsung tampil di header POS dan struk kasir.
                </div>

                <form id="form-outlet-edit" method="POST" action="" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="outlet-edit-nama" class="block text-xs font-semibold text-stone-600 mb-1.5">Nama Outlet</label>
                        <input type="text" id="outlet-edit-nama" name="nama_outlet" required maxlength="100"
                            class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm font-medium text-stone-900 placeholder-stone-400 focus:border-[#DC2626] focus:outline-none focus:ring-2 focus:ring-red-100"
                            placeholder="Contoh: LFC Cabang Cikarang">
                    </div>

                    <div>
                        <label for="outlet-edit-alamat" class="block text-xs font-semibold text-stone-600 mb-1.5">Alamat Lengkap</label>
                        <textarea id="outlet-edit-alamat" name="alamat" required maxlength="255" rows="3"
                            class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm font-medium text-stone-900 placeholder-stone-400 focus:border-[#DC2626] focus:outline-none focus:ring-2 focus:ring-red-100 resize-none"
                            placeholder="Jl. Raya No. 1, Cikarang..."></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-2">
                        <button type="button" data-close-modal="modal-outlet-edit"
                            class="w-full py-3 px-4 rounded-xl bg-white border border-stone-200 text-sm font-bold text-stone-700 hover:bg-stone-50 transition-colors cursor-pointer min-h-[44px]">
                            Batal
                        </button>
                        <button type="submit"
                            class="w-full py-3 px-4 rounded-xl bg-[#DC2626] hover:bg-[#B91C1C] text-sm font-bold text-white shadow-sm transition-colors cursor-pointer min-h-[44px]">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endpush


@push('scripts')
<script>
(function () {
    'use strict';

    // ─── CSRF Token ──────────────────────────────────────────────────────────
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

    // ─── Tab Navigasi ────────────────────────────────────────────────────────
    const tabBtns  = document.querySelectorAll('.peng-tab-btn');
    const tabPanels = {
        akun:   document.getElementById('tab-panel-akun'),
        outlet: document.getElementById('tab-panel-outlet'),
    };

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.tab;
            tabBtns.forEach(b => {
                const isActive = b.dataset.tab === target;
                b.classList.toggle('bg-[#DC2626]', isActive);
                b.classList.toggle('text-white',   isActive);
                b.classList.toggle('shadow-sm',    isActive);
                b.classList.toggle('font-bold',    isActive);
                b.classList.toggle('text-stone-600', !isActive);
                b.classList.toggle('font-semibold',  !isActive);
                b.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });
            Object.entries(tabPanels).forEach(([key, panel]) => {
                if (!panel) return;
                panel.classList.toggle('hidden', key !== target);
            });
        });
    });

    // ─── Toast Global ────────────────────────────────────────────────────────
    function showToast(message, type = 'success') {
        if (typeof window.showOwnerToast === 'function') {
            window.showOwnerToast(message, type);
        }
    }

    // Server-side flash toast
    const serverToast = document.getElementById('server-success-toast');
    if (serverToast) {
        showToast(serverToast.dataset.message, 'success');
    }

    // ─── Modal Open/Close ────────────────────────────────────────────────────
    function openModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        // Focus pertama elemen interaktif
        const first = el.querySelector('input, select, textarea, button');
        if (first) setTimeout(() => first.focus(), 50);
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('hidden');
        document.body.style.overflow = '';
    }

    // Tombol buka modal via data-open-modal
    document.addEventListener('click', e => {
        const openBtn = e.target.closest('[data-open-modal]');
        if (openBtn) {
            const modalId = openBtn.dataset.openModal;
            openModal(modalId);

            // Isi data Edit Kasir
            if (modalId === 'modal-kasir-edit') {
                const kasirId       = openBtn.dataset.kasirId;
                const kasirNama     = openBtn.dataset.kasirNama;
                const kasirUsername = openBtn.dataset.kasirUsername;
                const kasirOutlet   = openBtn.dataset.kasirOutlet;

                document.getElementById('edit-kasir-id').value    = kasirId;
                document.getElementById('kasir-edit-nama').value  = kasirNama;
                document.getElementById('kasir-edit-username').value = kasirUsername;
                document.getElementById('kasir-edit-password').value = '';

                const selectOutlet = document.getElementById('kasir-edit-outlet');
                if (selectOutlet) selectOutlet.value = kasirOutlet;

                const form = document.getElementById('form-kasir-edit');
                form.action = `/pengaturan/kasir/${kasirId}`;
            }

            // Isi data Edit Outlet
            if (modalId === 'modal-outlet-edit') {
                const outletId    = openBtn.dataset.outletId;
                const outletNama  = openBtn.dataset.outletNama;
                const outletAlamat = openBtn.dataset.outletAlamat;

                document.getElementById('outlet-edit-nama').value   = outletNama;
                document.getElementById('outlet-edit-alamat').value = outletAlamat;

                const form = document.getElementById('form-outlet-edit');
                form.action = `/pengaturan/outlet/${outletId}`;
            }
        }

        // Tombol tutup modal via data-close-modal
        const closeBtn = e.target.closest('[data-close-modal]');
        if (closeBtn) {
            closeModal(closeBtn.dataset.closeModal);
        }
    });

    // Tutup modal saat tekan Escape
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            document.querySelectorAll('[role="dialog"]:not(.hidden)').forEach(el => {
                closeModal(el.id);
            });
        }
    });

    // Auto buka modal owner jika ada error validasi dari server
    @if ($errors->any())
        // Jika error terkait owner (password_lama atau nama/username berkaitan owner)
        @if ($errors->has('password_lama') || (session()->has('_old_input') && old('_modal') === 'owner'))
            openModal('modal-owner');
        @endif
    @endif

    // ─── Toggle Status Kasir via AJAX ────────────────────────────────────────
    window.toggleKasirStatus = async function (kasirId, btn) {
        btn.disabled = true;
        btn.style.opacity = '0.6';

        try {
            const res = await fetch(`/pengaturan/kasir/${kasirId}/status`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
            });

            if (!res.ok) throw new Error('Gagal memperbarui status.');

            const data = await res.json();
            const aktif = data.status_aktif;

            // Update tampilan badge toggle
            const dot   = btn.querySelector('.status-dot');
            const label = btn.querySelector('.status-label');

            if (dot) {
                dot.classList.toggle('bg-emerald-500', aktif);
                dot.classList.toggle('bg-[#DC2626]', !aktif);
            }
            if (label) label.textContent = aktif ? 'Aktif' : 'Nonaktif';

            btn.dataset.status = aktif ? '1' : '0';
            btn.className = btn.className
                .replace(/bg-emerald-50|text-emerald-700|hover:bg-red-50|hover:text-\[#DC2626\]|bg-red-50|text-\[#DC2626\]|hover:bg-emerald-50|hover:text-emerald-700/g, '').trim();

            if (aktif) {
                btn.classList.add('bg-emerald-50', 'text-emerald-700', 'hover:bg-red-50', 'hover:text-[#DC2626]');
            } else {
                btn.classList.add('bg-red-50', 'text-[#DC2626]', 'hover:bg-emerald-50', 'hover:text-emerald-700');
            }

            showToast(data.message, 'success');
        } catch (err) {
            showToast(err.message ?? 'Terjadi kesalahan.', 'error');
        } finally {
            btn.disabled = false;
            btn.style.opacity = '';
        }
    };

})();
</script>
@endpush
