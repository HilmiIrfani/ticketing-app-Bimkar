<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login • {{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen grid lg:grid-cols-2">

        <!-- Left: brand panel -->
        <div class="hidden lg:flex relative overflow-hidden bg-blue-900 text-white flex-col justify-between p-12">
            <!-- decorative circles -->
            <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-blue-800/60"></div>
            <div class="absolute -bottom-32 -right-20 w-96 h-96 rounded-full bg-blue-800/40"></div>

            <a href="{{ route('home') }}" class="relative inline-flex w-fit items-center gap-2 text-sm text-blue-100 hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Beranda
            </a>

            <div class="relative max-w-md">
                <!-- ticket illustration -->
                <div class="mb-10 w-72 rotate-[-6deg] rounded-2xl bg-white text-blue-900 shadow-2xl flex overflow-hidden">
                    <div class="flex-1 p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-blue-400">E-Ticket</p>
                        <p class="mt-1 text-xl font-black italic uppercase">BengTix</p>
                        <p class="mt-3 text-xs text-gray-500">Konser • Seminar • Workshop</p>
                    </div>
                    <div class="border-l-2 border-dashed border-blue-200 px-4 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5h14a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3a2 2 0 0 0 0-4V7a2 2 0 0 1 2-2" />
                        </svg>
                    </div>
                </div>

                <h1 class="text-5xl font-bold leading-tight">Hi, Amankan Tiketmu yuk.</h1>
                <p class="mt-4 text-lg text-blue-100">BengTix: Beli tiket, auto asik.</p>
            </div>

            <p class="relative text-sm text-blue-200">&copy; {{ date('Y') }} BengTix. All rights reserved.</p>
        </div>

        <!-- Right: form -->
        <div class="flex items-center justify-center p-6 sm:p-12">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="inline-block mb-8">
                    <img src="{{ asset('assets/images/logo_bengkod.svg') }}" alt="BengTix" class="h-12">
                </a>

                <div class="card bg-base-100 shadow-xl">
                    <div class="card-body p-8">
                        <h2 class="text-3xl font-extrabold text-blue-900">Selamat Datang</h2>
                        <p class="text-sm text-gray-500">Masuk untuk membeli tiket dan melihat riwayat pembelianmu.</p>

                        <!-- Session Status -->
                        @if (session('status'))
                            <div role="alert" class="alert alert-success alert-soft mt-4 text-sm">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}" class="mt-4 space-y-4">
                            @csrf

                            <!-- Email Address -->
                            <fieldset class="fieldset">
                                <legend class="fieldset-legend text-sm">Email</legend>
                                <label class="input w-full {{ $errors->has('email') ? 'input-error' : '' }} focus-within:outline-blue-900">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 0 0 2.22 0L21 8M5 19h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2z" />
                                    </svg>
                                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                                        placeholder="nama@email.com" required autofocus autocomplete="username"
                                        class="grow border-0 focus:ring-0 p-0" />
                                </label>
                                @error('email')
                                    <p class="text-sm text-error mt-1">{{ $message }}</p>
                                @enderror
                            </fieldset>

                            <!-- Password -->
                            <fieldset class="fieldset">
                                <legend class="fieldset-legend text-sm">Password</legend>
                                <label class="input w-full {{ $errors->has('password') ? 'input-error' : '' }} focus-within:outline-blue-900">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2zm10-10V7a4 4 0 0 0-8 0v4h8z" />
                                    </svg>
                                    <input id="password" type="password" name="password" placeholder="••••••••"
                                        required autocomplete="current-password"
                                        class="grow border-0 focus:ring-0 p-0" />
                                    <button type="button" id="togglePassword" class="opacity-50 hover:opacity-100" aria-label="Tampilkan password">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                </label>
                                @error('password')
                                    <p class="text-sm text-error mt-1">{{ $message }}</p>
                                @enderror
                            </fieldset>

                            <!-- Remember Me & Forgot -->
                            <div class="flex items-center justify-between">
                                <label for="remember_me" class="label cursor-pointer gap-2">
                                    <input id="remember_me" type="checkbox" name="remember"
                                        class="checkbox checkbox-sm checked:bg-blue-900 checked:border-blue-900 checked:text-white" />
                                    <span class="text-sm text-gray-600">Ingat saya</span>
                                </label>

                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-sm font-medium text-blue-900 hover:underline">
                                        Lupa password?
                                    </a>
                                @endif
                            </div>

                            <button type="submit" class="btn btn-block bg-blue-900 hover:bg-blue-800 text-white border-0 mt-2">
                                Masuk
                            </button>
                        </form>

                        @if (Route::has('register'))
                            <div class="divider text-xs text-gray-400">ATAU</div>
                            <p class="text-center text-sm text-gray-600">
                                Belum punya akun?
                                <a href="{{ route('register') }}" class="font-semibold text-blue-900 hover:underline">Daftar sekarang</a>
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const input = document.getElementById('password');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            this.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    </script>
</body>
</html>
