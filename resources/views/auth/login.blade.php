<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pieslēgties · {{ config('app.name', 'Pilsētas bibliotēka') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:600,700|inter:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-display { font-family: 'Fraunces', Georgia, serif; }
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="bg-stone-50 text-stone-800 antialiased">
<div class="min-h-screen grid lg:grid-cols-2">

    {{-- Brand panel --}}
    <aside class="hidden lg:flex flex-col justify-between bg-stone-900 p-12 text-stone-100 relative overflow-hidden">
        <a href="/" class="flex items-center gap-2 font-display text-xl font-bold">
            <svg class="h-7 w-7 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            {{ config('app.name', 'Pilsētas bibliotēka') }}
        </a>

        <div class="relative z-10">
            <h2 class="font-display text-4xl font-bold leading-tight">Laipni lūdzam atpakaļ.<br>Jūsu nākamā grāmata gaida.</h2>
            <p class="mt-4 max-w-sm text-stone-400">Pārskatiet izsniegumus, uzziniet termiņus un meklējiet katalogā visās filiālēs.</p>
        </div>

        <div class="absolute -right-10 bottom-0 flex items-end gap-2 opacity-30" aria-hidden="true">
            <div class="h-40 w-8 rounded-t bg-amber-600"></div>
            <div class="h-56 w-10 rounded-t bg-stone-300"></div>
            <div class="h-44 w-7 rounded-t bg-emerald-700"></div>
            <div class="h-64 w-12 rounded-t bg-rose-700"></div>
            <div class="h-48 w-8 rounded-t bg-sky-700"></div>
            <div class="h-36 w-9 rounded-t bg-amber-300"></div>
        </div>

        <p class="relative z-10 text-sm text-stone-500">© {{ date('Y') }} {{ config('app.name', 'Pilsētas bibliotēka') }}</p>
    </aside>

    {{-- Form --}}
    <main class="flex items-center justify-center p-6 sm:p-12">
        <div class="w-full max-w-sm">
            <a href="/" class="lg:hidden mb-8 flex items-center gap-2 font-display text-xl font-bold text-stone-900">
                <svg class="h-7 w-7 text-amber-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                {{ config('app.name', 'Pilsētas bibliotēka') }}
            </a>

            <h1 class="font-display text-3xl font-bold text-stone-900">Pieslēgties</h1>
            <p class="mt-2 text-stone-600">Ievadiet datus, lai piekļūtu kontam.</p>

            @if (session('status'))
                <div class="mt-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-stone-700">E-pasts</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           class="mt-1.5 block w-full rounded-lg border-stone-300 bg-white px-3.5 py-2.5 shadow-sm focus:border-amber-600 focus:ring-amber-600 @error('email') border-red-400 @enderror">
                    @error('email')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm font-medium text-stone-700">Parole</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-amber-700 hover:text-amber-600">Aizmirsāt paroli?</a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           class="mt-1.5 block w-full rounded-lg border-stone-300 bg-white px-3.5 py-2.5 shadow-sm focus:border-amber-600 focus:ring-amber-600 @error('password') border-red-400 @enderror">
                    @error('password')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <label for="remember_me" class="flex items-center gap-2 text-sm text-stone-600">
                    <input id="remember_me" type="checkbox" name="remember" class="rounded border-stone-300 text-amber-700 focus:ring-amber-600">
                    Saglabāt mani pieslēgtu
                </label>

                <button type="submit" class="w-full rounded-lg bg-amber-700 px-4 py-3 font-medium text-white shadow-sm hover:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-600 focus:ring-offset-2 transition">
                    Pieslēgties
                </button>
            </form>

            @if (Route::has('register'))
                <p class="mt-8 text-center text-sm text-stone-600">
                    Jaunais bibliotēkā?
                    <a href="{{ route('register') }}" class="font-medium text-amber-700 hover:text-amber-600">Izveidot kontu</a>
                </p>
            @endif
        </div>
    </main>
</div>
</body>
</html>