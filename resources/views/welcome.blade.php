<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Pilsētas bibliotēka') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:600,700|inter:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-display { font-family: 'Fraunces', Georgia, serif; }
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="bg-stone-50 text-stone-800 antialiased">

    {{-- Top bar --}}
    <header class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
        <a href="/" class="flex items-center gap-2 font-display text-xl font-bold text-stone-900">
            <svg class="h-7 w-7 text-amber-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            {{ config('app.name', 'Pilsētas bibliotēka') }}
        </a>
        <nav class="flex items-center gap-3 text-sm font-medium">
            @auth
                <a href="{{ route('dashboard') }}" class="rounded-full bg-stone-900 px-5 py-2 text-white hover:bg-stone-700 transition">Informācijas panelis</a>
            @else
                <a href="{{ route('login') }}" class="px-3 py-2 text-stone-700 hover:text-stone-900">Pieslēgties</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="rounded-full bg-amber-700 px-5 py-2 text-white hover:bg-amber-600 transition">Pievienoties bibliotēkai</a>
                @endif
            @endauth
        </nav>
    </header>

    {{-- Hero --}}
    <section class="max-w-6xl mx-auto px-6 pt-10 pb-20 grid lg:grid-cols-2 gap-12 items-center">
        <div>
            <span class="inline-block rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-amber-800">Jūsu pilsētas bibliotēka tiešsaistē</span>
            <h1 class="mt-5 font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight text-stone-900">
                Atrodi. Izņem.<br>Atdod <span class="text-amber-700">jebkurā filiālē.</span>
            </h1>
            <p class="mt-5 text-lg text-stone-600 max-w-xl">
                Meklē desmitiem tūkstošu grāmatu, uzzini pieejamību un vienuviet seko saviem izsniegumiem un termiņiem. Izņem vienā filiālē, atdod citā.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                @auth
                    <a href="{{ route('catalog') }}" class="rounded-full bg-amber-700 px-6 py-3 font-medium text-white hover:bg-amber-600 transition">Pārlūkot katalogu</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-full bg-amber-700 px-6 py-3 font-medium text-white hover:bg-amber-600 transition">Pieslēdzieties, lai pārlūkotu</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="rounded-full border border-stone-300 bg-white px-6 py-3 font-medium text-stone-800 hover:border-stone-400 transition">Izveidot kontu</a>
                    @endif
                @endauth
            </div>
        </div>

        {{-- Decorative bookshelf --}}
        <div class="relative mx-auto w-full max-w-md" aria-hidden="true">
            <div class="absolute -inset-4 rounded-[2rem] bg-gradient-to-br from-amber-100 to-stone-200 -rotate-2"></div>
            <div class="relative rounded-3xl bg-stone-900 p-6 shadow-xl">
                @foreach ([
                    [['bg-amber-600','h-28','w-6'],['bg-stone-200','h-32','w-8'],['bg-emerald-700','h-24','w-5'],['bg-rose-700','h-30','w-7'],['bg-amber-300','h-28','w-6'],['bg-sky-700','h-32','w-9'],['bg-stone-500','h-26','w-5']],
                    [['bg-rose-600','h-30','w-7'],['bg-amber-200','h-24','w-5'],['bg-stone-300','h-32','w-8'],['bg-emerald-600','h-28','w-6'],['bg-sky-500','h-30','w-5'],['bg-amber-700','h-32','w-8'],['bg-stone-400','h-24','w-6']],
                ] as $shelf)
                    <div class="flex items-end gap-1.5 border-b-4 border-stone-700 pb-0 {{ $loop->first ? 'mb-6' : '' }}">
                        @foreach ($shelf as [$color, $height, $width])
                            <div class="{{ $color }} {{ $width }} rounded-t-sm" style="height: {{ (int) filter_var($height, FILTER_SANITIZE_NUMBER_INT) * 4 }}px"></div>
                        @endforeach
                    </div>
                @endforeach
                <p class="mt-5 text-center text-sm text-stone-400">Atvērta no pirmdienas līdz sestdienai katrā filiālē</p>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="bg-white border-y border-stone-200">
        <div class="max-w-6xl mx-auto px-6 py-16 grid gap-8 md:grid-cols-3">
            @foreach ([
                ['Vienkārša kataloga meklēšana', 'Meklējiet pēc nosaukuma vai autora un uzreiz redziet, cik eksemplāru ir pieejams katrā filiālē.', 'M21 21l-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0z'],
                ['Katrs izsniegums tiek reģistrēts', 'Izsniegšanas datumi, atdošanas termiņi un pilna izsniegumu vēsture ir pieejami informācijas panelī.', 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1z'],
                ['Atdodiet jebkurā filiālē', 'Beidzāt lasīt grāmatu? Nododiet to tuvākajā filiālē. Mēs pārvietosim to atpakaļ.', 'M8 7h12m0 0-4-4m4 4-4 4M16 17H4m0 0 4 4m-4-4 4-4'],
            ] as [$title, $text, $icon])
                <div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-800">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                    </div>
                    <h3 class="mt-4 font-display text-xl font-semibold text-stone-900">{{ $title }}</h3>
                    <p class="mt-2 text-stone-600">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <footer class="max-w-6xl mx-auto px-6 py-8 text-sm text-stone-500 flex flex-wrap justify-between gap-2">
@auth
    <p class="mt-4 text-lg font-semibold text-stone-700">Hi, {{ auth()->user()->name }}!</p>

    @if (auth()->user()->hasRole('admin'))
        <span class="badge mt-2 bg-amber-100 text-amber-800">ADmin</span>
    @elseif (auth()->user()->hasRole('librarian'))
        <span class="badge mt-2 bg-emerald-100 text-emerald-800">Bibliotekār</span>
    @endif
@endauth        <span>Grāmatas ikvienam — filiāles visā pilsētā.</span>
    </footer>
</body>
</html>