@extends('layouts.app')

@section('title', 'Profil Pengguna - Barcoventory')

@section('content')
    <div class="space-y-6" x-data="{
        originalName: '{{ addslashes(auth()->user()->name) }}',
        originalEmail: '{{ addslashes(auth()->user()->email) }}',
        name: '{{ addslashes(old('name', auth()->user()->name)) }}',
        email: '{{ addslashes(old('email', auth()->user()->email)) }}',
        password: '',
        password_confirmation: '',
        get hasChanges() {
            return this.name.trim() !== this.originalName || 
                   this.email.trim() !== this.originalEmail || 
                   this.password !== '' || 
                   this.password_confirmation !== '';
        }
    }">
        <!-- Header Page -->
        <div>
            <div class="text-xs font-mono-code text-blue-800 uppercase tracking-wider font-semibold">
                [PROFILE & SETTING]
            </div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight mt-1">Pengaturan Profil</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- FORM PROFILE (Kiri - 2 Kolom) -->
            <div class="lg:col-span-2">
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Informasi Dasar -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50">
                            <h2 class="text-lg font-bold text-slate-800">Informasi Dasar</h2>
                            <p class="text-sm text-slate-500 mt-1">Perbarui nama dan alamat email akun Anda.</p>
                        </div>

                        <div class="p-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <!-- Nama -->
                                <div class="sm:col-span-2">
                                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                                    <input type="text" name="name" id="name"
                                        x-model="name" required
                                        class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('name') border-red-500 ring-1 ring-red-500 @enderror">
                                    @error('name')
                                        <p class="text-sm text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="sm:col-span-2">
                                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                                    <input type="email" name="email" id="email"
                                        x-model="email" required
                                        class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('email') border-red-500 ring-1 ring-red-500 @enderror">
                                    @error('email')
                                        <p class="text-sm text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Keamanan & Password -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50">
                            <h2 class="text-lg font-bold text-slate-800">Keamanan</h2>
                            <p class="text-sm text-slate-500 mt-1">Ubah kata sandi Anda jika diperlukan.</p>
                        </div>

                        <div class="p-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <!-- Password Baru -->
                                <div class="sm:col-span-1">
                                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                                    <input type="password" name="password" id="password"
                                        x-model="password"
                                        placeholder="Kosongkan jika tidak diubah"
                                        class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('password') border-red-500 ring-1 ring-red-500 @enderror">
                                    @error('password')
                                        <p class="text-sm text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Konfirmasi Password -->
                                <div class="sm:col-span-1">
                                    <label for="password_confirmation"
                                        class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi Sandi</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        x-model="password_confirmation"
                                        placeholder="Ulangi sandi baru"
                                        class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end pt-2">
                        <button type="submit"
                            :disabled="!hasChanges"
                            class="bg-[#0B2447] hover:bg-[#1E3A8A] disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-[#0B2447] text-white px-8 py-2.5 rounded-xl font-semibold shadow-sm shadow-blue-900/20 transition-all flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                            </svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- DANGER ZONE (Kanan - 1 Kolom) -->
            <div class="lg:col-span-1">
                <!-- Action Area / Logout -->
                <div class="bg-red-50/50 rounded-2xl border border-red-100 shadow-sm overflow-hidden p-6 relative">
                    <!-- absolute red dot top right -->
                    <div class="absolute top-5 right-5 w-2 h-2 rounded-full bg-red-500 animate-pulse"></div>

                    <h3 class="text-red-800 font-bold mb-2">Sesi Terminal</h3>
                    <p class="text-sm text-red-600 mb-6">Pastikan semua pekerjaan Anda telah tersimpan sebelum keluar dari sesi aplikasi.</p>
                    
                    <button type="button" onclick="document.getElementById('logout-form').submit();"
                        class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 px-4 rounded-xl shadow-sm transition-colors flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Keluar Aplikasi
                    </button>
                </div>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>

        </div>
    </div>
@endsection
