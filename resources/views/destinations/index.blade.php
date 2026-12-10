@use('App\Support\Locale')
<x-layouts.app :title="__('Destinasi')">
    <header class="mx-auto max-w-7xl px-6 pt-2">
        <div class="flex flex-wrap items-end justify-between gap-6 rounded-[32px] bg-sky p-8 md:p-12">
            <div class="flex max-w-2xl flex-col gap-3">
                <nav class="text-sm font-semibold text-muted" aria-label="breadcrumb"><a href="{{ Locale::route('home') }}" class="text-brand">{{ __('Beranda') }}</a> / {{ __('Destinasi') }}</nav>
                <h1 class="muncul text-4xl font-extrabold leading-tight tracking-tight md:text-[52px]">{{ __('Destinasi di Sulawesi Tengah') }}</h1>
                <p class="muncul tunda-1 text-[17px] leading-relaxed text-ink-soft">{{ __('Telusuri pantai, danau, gunung, dan situs budaya di 12 kabupaten dan Kota Palu.') }}</p>
            </div>
            <form method="get" class="flex w-full max-w-sm items-center gap-2.5 rounded-full bg-white px-4.5 shadow-[0_8px_24px_rgba(20,33,61,.08)]">
                @foreach ($selectedRegions as $slug)<input type="hidden" name="wilayah[]" value="{{ $slug }}">@endforeach
                @if ($category)<input type="hidden" name="kategori" value="{{ $category }}">@endif
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#5C6B85" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                <label for="q" class="sr-only">{{ __('Cari destinasi') }}</label>
                <input id="q" type="search" name="q" value="{{ $search }}" placeholder="{{ __('Cari nama tempat…') }}" class="min-h-14 flex-1 border-0 text-base outline-none">
            </form>
        </div>
    </header>

    <div class="mx-auto flex max-w-7xl flex-wrap items-start gap-8 px-6 pt-8 pb-20">
        <aside class="w-full rounded-3xl bg-cloud p-6 md:w-[260px] md:shrink-0">
            <form method="get" x-data @change="$el.submit()" class="flex flex-col gap-3">
                @if ($category)<input type="hidden" name="kategori" value="{{ $category }}">@endif
                @if ($search !== '')<input type="hidden" name="q" value="{{ $search }}">@endif
                <h2 class="text-[15px] font-extrabold">{{ __('Wilayah') }}</h2>
                @foreach ($regions as $region)
                    <label class="flex min-h-8 items-center gap-2.5 text-[15px]">
                        <input type="checkbox" name="wilayah[]" value="{{ $region->slug }}" @checked(in_array($region->slug, $selectedRegions)) class="h-[18px] w-[18px] accent-brand">
                        <span class="flex-1">{{ $region->name }}</span>
                        <span class="text-xs text-muted">{{ $region->destinations_count }}</span>
                    </label>
                @endforeach
                <noscript><button type="submit" class="mt-2 rounded-full bg-ink px-4 py-2.5 text-sm font-bold text-white">{{ __('Terapkan') }}</button></noscript>
            </form>
        </aside>

        <section class="flex min-w-0 flex-[999_1_560px] flex-col gap-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap gap-2" role="tablist">
                    @php($baseQuery = array_filter(['wilayah' => $selectedRegions, 'q' => $search ?: null]))
                    <a href="{{ Locale::route('destinations.index', $baseQuery) }}" role="tab" @class(['flex min-h-11 items-center rounded-full px-4.5 text-sm font-bold', 'bg-ink text-white' => ! $category, 'bg-chip text-ink' => $category]) aria-selected="{{ $category ? 'false' : 'true' }}">{{ __('Semua') }}</a>
                    @foreach ($categories as $item)
                        <a href="{{ Locale::route('destinations.index', $baseQuery + ['kategori' => $item->slug]) }}" role="tab" @class(['flex min-h-11 items-center rounded-full px-4.5 text-sm font-bold', 'bg-ink text-white' => $category === $item->slug, 'bg-chip text-ink' => $category !== $item->slug]) aria-selected="{{ $category === $item->slug ? 'true' : 'false' }}">{{ $item->name }}</a>
                    @endforeach
                </div>
                <span class="text-sm text-muted">{{ trans_choice(':count destinasi', $destinations->total(), ['count' => $destinations->total()]) }}</span>
            </div>

            @if ($destinations->isEmpty())
                <div class="rounded-3xl bg-cloud p-10 text-center text-ink-soft">{{ __('Belum ada destinasi yang cocok. Coba ubah filter atau kata kunci.') }}</div>
            @else
                <div class="grid grid-cols-[repeat(auto-fill,minmax(260px,1fr))] gap-5">
                    @foreach ($destinations as $destination)
                        <x-destination-card :destination="$destination" />
                    @endforeach
                </div>
                {{ $destinations->links() }}
            @endif
        </section>
    </div>
</x-layouts.app>
