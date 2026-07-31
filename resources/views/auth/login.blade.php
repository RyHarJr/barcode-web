<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login - Barcoventory</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>
        .login-bg {
            background: linear-gradient(135deg, var(--color-primary-dark) 0%, var(--color-primary) 100%);
            position: relative;
            overflow: hidden;
        }
        .login-bg::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 60%);
            animation: pulse-bg 15s linear infinite;
        }
        @keyframes pulse-bg {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body class="min-h-screen w-full login-bg overflow-x-hidden flex flex-col justify-center items-center">

    <!-- FLASH ALERTS (TOAST) -->
    <div class="fixed top-4 left-4 right-4 sm:left-auto sm:right-4 z-[9998] flex flex-col gap-3 pointer-events-none sm:max-w-md w-auto sm:w-full">
         
         <!-- Pure Vanilla JS Toast -->
         <div id="vanilla-toast" class="pointer-events-auto bg-white rounded-xl border border-red-200 shadow-lg shadow-red-100/50 p-4 items-start gap-3 transition-all duration-500 opacity-0 translate-x-12 scale-95" style="display: none;">
             <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-red-100 flex items-center justify-center">
                 <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                 </svg>
             </div>
             <div class="flex-1 min-w-0">
                 <div class="font-bold text-xs tracking-wide text-red-800 uppercase font-mono-code mb-0.5">Login Gagal</div>
                 <div class="text-sm text-slate-700 font-medium leading-snug" id="vanilla-toast-msg"></div>
             </div>
             <button type="button" onclick="document.getElementById('vanilla-toast').style.display = 'none'" class="flex-shrink-0 text-slate-400 hover:text-slate-600 transition-colors">
                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
             </button>
         </div>
        @if (session('error'))
            <div x-data="{ show: false }" x-show="show" x-cloak
                 x-init="$nextTick(() => { show = true; setTimeout(() => show = false, 5000) })"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 translate-x-12 scale-95"
                 x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-x-12 scale-95"
                 class="pointer-events-auto bg-white rounded-xl border border-red-200 shadow-lg shadow-red-100/50 p-4 flex items-start gap-3">
                <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-red-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-bold text-xs tracking-wide text-red-800 uppercase font-mono-code mb-0.5">Login Gagal</div>
                    <div class="text-sm text-slate-700 font-medium leading-snug">{{ session('error') }}</div>
                </div>
                <button @click="show = false" class="flex-shrink-0 text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif
        
        @if ($errors->any())
            <div x-data="{ show: false }" x-show="show" x-cloak
                 x-init="$nextTick(() => { show = true; setTimeout(() => show = false, 5000) })"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 translate-x-12 scale-95"
                 x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-x-12 scale-95"
                 class="pointer-events-auto bg-white rounded-xl border border-red-200 shadow-lg shadow-red-100/50 p-4 flex items-start gap-3">
                <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-red-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-bold text-xs tracking-wide text-red-800 uppercase font-mono-code mb-0.5">Validasi Gagal</div>
                    <ul class="text-sm text-slate-700 font-medium leading-snug list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button @click="show = false" class="flex-shrink-0 text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif
    </div>

    <div class="w-full max-w-md z-10 px-5 sm:px-0" style="animation: fadeSlideUp 0.6s ease-out both;">
        <div class="text-center mb-6 sm:mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 sm:w-16 sm:h-16 rounded-2xl bg-white/10 border border-white/20 text-white font-bold text-2xl sm:text-3xl font-mono-code mb-2 sm:mb-4 shadow-lg backdrop-blur-sm">
                BV
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-wide">BARCOVENTORY</h1>
            <div class="text-xs sm:text-sm text-blue-200/80 font-mono-code mt-1 uppercase tracking-widest">Secure Access Terminal</div>
        </div>

        <div class="glass-card rounded-2xl p-5 sm:p-8 border border-white/20">
            <form action="{{ route('login') }}" method="POST" class="space-y-5"
                  x-data="{ loading: false }"
                  @submit.prevent="
                      loading = true;
                      fetch($el.action, {
                          method: 'POST',
                          body: new FormData($el),
                          headers: {
                              'Accept': 'application/json',
                              'X-Requested-With': 'XMLHttpRequest'
                          }
                      }).then(res => {
                          // Handle non-JSON responses gracefully
                          const contentType = res.headers.get('content-type');
                          if (contentType && contentType.indexOf('application/json') !== -1) {
                              return res.json().then(data => ({status: res.status, data}));
                          } else {
                              return {status: res.status, data: {message: 'Server mengembalikan respons yang tidak valid. Pastikan server berjalan normal.'}};
                          }
                      })
                      .then(res => {
                          loading = false;
                          
                          const showVanillaToast = (msg) => {
                              const t = document.getElementById('vanilla-toast');
                              document.getElementById('vanilla-toast-msg').innerText = msg;
                              t.style.display = 'flex';
                              t.classList.remove('opacity-100', 'translate-x-0', 'scale-100');
                              t.classList.add('opacity-0', 'translate-x-12', 'scale-95');
                              setTimeout(() => {
                                  t.classList.remove('opacity-0', 'translate-x-12', 'scale-95');
                                  t.classList.add('opacity-100', 'translate-x-0', 'scale-100');
                              }, 50);
                              setTimeout(() => {
                                  t.classList.remove('opacity-100', 'translate-x-0', 'scale-100');
                                  t.classList.add('opacity-0', 'translate-x-12', 'scale-95');
                                  setTimeout(() => t.style.display = 'none', 300);
                              }, 5000);
                          };

                          if (res.status === 422 || res.status === 401 || res.status === 400 || res.status === 500) {
                              const errors = res.data.errors;
                              let errorMsg = res.data.message || 'Login gagal';
                              if (errors && Object.keys(errors).length > 0) {
                                  const firstKey = Object.keys(errors)[0];
                                  errorMsg = errors[firstKey][0];
                              }
                              showVanillaToast(errorMsg);
                          } else if (res.data && res.data.redirect) {
                              window.location.href = res.data.redirect;
                          } else {
                              showVanillaToast('Terjadi kesalahan tidak terduga.');
                          }
                      }).catch(err => {
                          loading = false;
                          console.error(err);
                          const t = document.getElementById('vanilla-toast');
                          document.getElementById('vanilla-toast-msg').innerText = 'Gagal terhubung ke server.';
                          t.style.display = 'flex';
                          setTimeout(() => {
                              t.classList.remove('opacity-0', 'translate-x-12', 'scale-95');
                              t.classList.add('opacity-100', 'translate-x-0', 'scale-100');
                          }, 50);
                      });
                  ">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Email Akses</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                            class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 border border-slate-300 rounded-lg text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition-colors">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kode Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input type="password" id="password" name="password" required
                            class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 border border-slate-300 rounded-lg text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition-colors">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full btn btn-primary py-3 flex justify-center items-center gap-2 text-base transition-all"
                            :disabled="loading" :class="{'opacity-75 cursor-wait': loading}">
                        <svg x-show="!loading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        <svg x-show="loading" x-cloak class="animate-spin w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-text="loading ? 'Memproses...' : 'Masuk Sistem'">Masuk Sistem</span>
                    </button>
                </div>
            </form>
        </div>
        
        <div class="text-center mt-8 text-blue-200/50 text-xs font-mono-code">
            SISTEM INVENTORI TERPUSAT &copy; {{ date('Y') }}
        </div>
    </div>
</body>
</html>
