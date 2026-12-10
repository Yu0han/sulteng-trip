@use('App\Support\Locale')
<x-layouts.app :title="__('Panduan')">
    <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6 pt-2 pb-20">
        <div class="flex flex-col gap-3 rounded-[32px] bg-sky p-8 md:p-12">
            <h1 class="muncul text-4xl font-extrabold tracking-tight md:text-[52px]">{{ __('Panduan wisata') }}</h1>
            <p class="muncul tunda-1 max-w-2xl text-[17px] leading-relaxed text-ink-soft">{{ __('Rute, kuliner, dan tips perjalanan di Sulawesi Tengah.') }}</p>
        </div>
        @if ($posts->isEmpty())
            <div class="rounded-3xl bg-cloud p-10 text-center text-ink-soft">{{ __('Artikel panduan segera hadir.') }}</div>
        @else
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <a href="{{ Locale::route('posts.show', $post) }}" class="kotak flex flex-col gap-3 rounded-[28px] bg-cloud p-3 text-ink">
                        <x-picture :src="$post->cover" :alt="$post->title" class="aspect-video w-full rounded-[20px]" />
                        <div class="flex flex-col gap-2 px-2 pb-3">
                            @if ($post->category)<span class="text-xs font-bold uppercase tracking-wider text-brand">{{ __(ucfirst($post->category)) }}</span>@endif
                            <h2 class="text-xl font-extrabold leading-snug">{{ $post->title }}</h2>
                            @if ($post->excerpt)<p class="text-[15px] leading-relaxed text-ink-soft">{{ $post->excerpt }}</p>@endif
                        </div>
                    </a>
                @endforeach
            </div>
            {{ $posts->links() }}
        @endif
    </div>
</x-layouts.app>
