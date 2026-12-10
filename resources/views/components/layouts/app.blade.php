@props(['title' => null, 'description' => null])
@use('App\Support\Locale')
@php($isEn = app()->getLocale() === 'en')
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('app.name') }}</title>
    <meta name="description" content="{{ $description ?? __('Panduan wisata dan pemesanan paket tur di Sulawesi Tengah.') }}">
    <link rel="alternate" hreflang="id" href="{{ Locale::switchUrl('id') }}">
    <link rel="alternate" hreflang="en" href="{{ Locale::switchUrl('en') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-ink antialiased">
<header x-data="{ open: false }" class="mx-auto max-w-7xl px-6 py-5">
    <nav class="flex flex-wrap items-center gap-6">
        <a href="{{ Locale::route('home') }}" class="flex items-center gap-2 text-xl font-extrabold text-ink">
            <svg width="28" height="28" viewBox="0 0 28 28" aria-hidden="true"><circle cx="14" cy="14" r="13" fill="#FFC83D"/><path d="M4 17c3-2 6-2 10 0s7 2 10 0" stroke="#1D63C9" stroke-width="2.5" fill="none" stroke-linecap="round"/></svg>
            {{ config('app.name') }}
        </a>
        <button type="button" class="ml-auto flex h-11 w-11 items-center justify-center rounded-full bg-chip md:hidden" @click="open = !open" :aria-expanded="open" aria-label="{{ __('Menu') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
        <div :class="open ? 'flex' : 'hidden'" class="w-full flex-col gap-2 text-[15px] font-semibold md:flex md:w-auto md:flex-1 md:flex-row md:justify-center">
            @foreach ([['destinations.index', 'Destinasi'], ['packages.index', 'Paket Tur'], ['posts.index', 'Panduan']] as [$routeName, $label])
                @php($active = request()->routeIs($routeName, "en.{$routeName}", str_replace('.index', '.show', $routeName), 'en.'.str_replace('.index', '.show', $routeName)))
                <a href="{{ Locale::route($routeName) }}" @class(['rounded-full px-4 py-2.5 transition-colors', 'bg-brand-soft text-brand' => $active, 'text-ink hover:bg-chip' => ! $active])>{{ __($label) }}</a>
            @endforeach
        </div>
        <div :class="open ? 'flex' : 'hidden'" class="items-center gap-2.5 md:flex">
            <a href="{{ Locale::switchUrl($isEn ? 'id' : 'en') }}" class="flex h-11 items-center rounded-full bg-chip px-4 text-sm font-bold text-ink" hreflang="{{ $isEn ? 'id' : 'en' }}">{{ $isEn ? 'ID' : 'EN' }}</a>
            <a href="{{ Locale::route('packages.index') }}" class="tombol rounded-full bg-ink px-5 py-3 text-[15px] font-bold text-white">{{ __('Pesan Tur') }}</a>
        </div>
    </nav>
</header>

<main>
    {{ $slot }}
</main>

<footer class="mt-8 bg-cloud">
    <div class="mx-auto flex max-w-7xl flex-wrap justify-between gap-8 px-6 py-10 text-sm leading-7 text-muted">
        <div class="flex max-w-xs flex-col gap-1.5">
            <span class="text-lg font-extrabold text-ink">{{ config('app.name') }}</span>
            <span>{{ __('Panduan wisata dan pemesanan paket tur di Sulawesi Tengah.') }}</span>
        </div>
        <div class="flex flex-col">
            <span class="font-bold text-ink">{{ __('Jelajahi') }}</span>
            <a href="{{ Locale::route('destinations.index') }}" class="text-muted hover:text-brand">{{ __('Destinasi') }}</a>
            <a href="{{ Locale::route('packages.index') }}" class="text-muted hover:text-brand">{{ __('Paket Tur') }}</a>
            <a href="{{ Locale::route('posts.index') }}" class="text-muted hover:text-brand">{{ __('Panduan') }}</a>
        </div>
        <div class="flex flex-col">
            <span class="font-bold text-ink">{{ __('Kontak') }}</span>
            <span>[EMAIL]</span>
            <span>WhatsApp [NOMOR]</span>
        </div>
    </div>
</footer>
</body>
</html>
