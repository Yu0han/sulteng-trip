@use('App\Support\Locale')
<x-layouts.app :title="$destination->name" :description="\Illuminate\Support\Str::limit(strip_tags((string) $destination->description), 150)">
    <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6 pt-2 pb-20">
        <div class="flex flex-col gap-2.5">
            <nav class="text-sm font-semibold text-muted" aria-label="breadcrumb"><a href="{{ Locale::route('home') }}" class="text-brand">{{ __('Beranda') }}</a> / <a href="{{ Locale::route('destinations.index') }}" class="text-brand">{{ __('Destinasi') }}</a> / {{ $destination->name }}</nav>
            <h1 class="muncul text-4xl font-extrabold tracking-tight md:text-5xl">{{ $destination->name }}</h1>
            <div class="flex flex-wrap gap-2 text-sm font-bold">
                <a href="{{ Locale::route('destinations.index', ['wilayah' => [$destination->region->slug]]) }}" class="rounded-full bg-chip px-3 py-2 text-ink">{{ $destination->region->name }}</a>
                <a href="{{ Locale::route('destinations.index', ['kategori' => $destination->category->slug]) }}" class="rounded-full bg-chip px-3 py-2 text-ink">{{ $destination->category->name }}</a>
            </div>
        </div>

        <x-picture :src="$destination->cover" :alt="$destination->name" :tone="$destination->category->slug" class="muncul tunda-1 aspect-[21/9] w-full rounded-[32px]" />

        <div class="flex flex-wrap items-start gap-8">
            <article class="flex min-w-0 flex-[999_1_560px] flex-col gap-8">
                <section class="flex flex-col gap-3">
                    <h2 class="text-2xl font-extrabold">{{ __('Tentang :name', ['name' => $destination->name]) }}</h2>
                    <div class="whitespace-pre-line text-[17px] leading-relaxed text-ink-soft">{{ $destination->description }}</div>
                </section>
                @if ($destination->how_to_get_there)
                    <section class="flex flex-col gap-3 rounded-3xl bg-cloud p-6">
                        <h2 class="text-xl font-extrabold">{{ __('Cara ke sana') }}</h2>
                        <div class="whitespace-pre-line leading-relaxed text-ink-soft">{{ $destination->how_to_get_there }}</div>
                    </section>
                @endif
                @if ($destination->lat && $destination->lng)
                    <a href="https://www.google.com/maps/search/?api=1&query={{ $destination->lat }},{{ $destination->lng }}" target="_blank" rel="noopener" class="tombol self-start rounded-full border-[1.5px] border-line px-5 py-3 font-bold text-ink">{{ __('Buka di peta') }} ↗</a>
                @endif
            </article>

            <aside class="flex w-full flex-col gap-4 rounded-[28px] p-6 shadow-[0_16px_48px_rgba(20,33,61,.12)] md:max-w-sm md:flex-1">
                <h2 class="text-lg font-extrabold">{{ __('Paket ke sini') }}</h2>
                @forelse ($destination->tourPackages->where('is_active', true) as $package)
                    <a href="{{ Locale::route('packages.show', $package) }}" class="flex items-center justify-between gap-3 rounded-2xl bg-cloud p-4 text-ink transition-colors hover:bg-brand-soft">
                        <span class="flex flex-col">
                            <span class="font-bold">{{ $package->title }}</span>
                            <span class="text-sm text-muted">{{ trans_choice(':count hari', $package->duration_days, ['count' => $package->duration_days]) }} · {{ Locale::rupiah($package->price_per_person) }}</span>
                        </span>
                        <span class="text-brand" aria-hidden="true">→</span>
                    </a>
                @empty
                    <p class="text-sm text-muted">{{ __('Belum ada paket ke destinasi ini. Tanyakan tur kustom lewat WhatsApp.') }}</p>
                @endforelse
            </aside>
        </div>

        @if ($related->isNotEmpty())
            <section class="flex flex-col gap-5 pt-6">
                <h2 class="text-2xl font-extrabold">{{ __('Destinasi serupa') }}</h2>
                <div class="grid grid-cols-[repeat(auto-fill,minmax(260px,1fr))] gap-5">
                    @foreach ($related as $item)
                        <x-destination-card :destination="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.app>
