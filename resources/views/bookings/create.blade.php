@use('App\Support\Locale')
<x-layouts.app :title="__('Data pemesan')">
    <div class="mx-auto flex max-w-5xl flex-col gap-6 px-6 pt-2 pb-20">
        <x-booking-steps :current="2" />
        <div class="flex flex-wrap items-start gap-8">
            <form method="post" action="{{ Locale::route('bookings.store', $package) }}" class="flex min-w-0 flex-[999_1_420px] flex-col gap-4">
                @csrf
                <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                <input type="hidden" name="participants" value="{{ $participants }}">
                <h1 class="text-3xl font-extrabold">{{ __('Data pemesan') }}</h1>
                @foreach ([['customer_name', 'Nama lengkap', 'text', 'name'], ['email', 'Email', 'email', 'email'], ['phone', 'Nomor WhatsApp', 'tel', 'tel']] as [$field, $label, $type, $autocomplete])
                    <label class="flex flex-col gap-1.5 text-[13px] font-bold text-muted">{{ __($label) }}
                        <input type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}" autocomplete="{{ $autocomplete }}" required class="min-h-12 rounded-[14px] border border-line px-3 text-base font-medium text-ink">
                        @error($field)<span class="font-medium text-[#B42318]">{{ $message }}</span>@enderror
                    </label>
                @endforeach
                @error('schedule_id')<p class="text-sm text-[#B42318]">{{ $message }}</p>@enderror
                @error('participants')<p class="text-sm text-[#B42318]">{{ $message }}</p>@enderror
                <div class="flex gap-2 pt-2">
                    <a href="{{ Locale::route('packages.show', $package) }}" class="flex min-h-13 items-center rounded-full border-[1.5px] border-line px-5 font-bold text-ink">{{ __('Kembali') }}</a>
                    <button type="submit" class="tombol min-h-13 flex-1 rounded-full bg-brand text-base font-extrabold text-white">{{ __('Lanjut ke pembayaran') }}</button>
                </div>
            </form>
            <aside class="flex w-full flex-col gap-3 rounded-[28px] bg-cloud p-6 md:max-w-sm md:flex-1">
                <span class="text-lg font-extrabold">{{ $package->title }}</span>
                <dl class="grid grid-cols-2 gap-y-2 text-[15px]">
                    <dt class="text-muted">{{ __('Berangkat') }}</dt><dd class="text-right font-semibold">{{ $schedule->departure_date->locale(app()->getLocale())->translatedFormat('j M Y') }}</dd>
                    <dt class="text-muted">{{ __('Peserta') }}</dt><dd class="text-right font-semibold">{{ $participants }}</dd>
                    <dt class="text-muted">{{ __('Harga per orang') }}</dt><dd class="text-right font-semibold">{{ Locale::rupiah($package->price_per_person) }}</dd>
                    <dt class="border-t border-dashed border-line pt-2 text-muted">{{ __('Total') }}</dt><dd class="border-t border-dashed border-line pt-2 text-right text-lg font-extrabold">{{ Locale::rupiah($package->price_per_person * $participants) }}</dd>
                </dl>
            </aside>
        </div>
    </div>
</x-layouts.app>
