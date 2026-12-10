@use('App\Support\Locale')
<x-layouts.app :title="$post->title" :description="$post->excerpt">
    <article class="mx-auto flex max-w-3xl flex-col gap-6 px-6 pt-2 pb-20">
        <nav class="text-sm font-semibold text-muted" aria-label="breadcrumb"><a href="{{ Locale::route('posts.index') }}" class="text-brand">{{ __('Panduan') }}</a></nav>
        <h1 class="muncul text-4xl font-extrabold leading-tight tracking-tight md:text-5xl">{{ $post->title }}</h1>
        <span class="text-sm text-muted">{{ $post->published_at->locale(app()->getLocale())->translatedFormat('j F Y') }}</span>
        <x-picture :src="$post->cover" :alt="$post->title" class="aspect-video w-full rounded-[28px]" />
        <div class="whitespace-pre-line text-[17px] leading-relaxed text-ink-soft">{{ $post->body }}</div>
    </article>
</x-layouts.app>
