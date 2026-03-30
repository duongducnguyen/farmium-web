@props(['dropdown' => false])

@php
    $currentLocale = app()->getLocale();
    $locales = config('app.supported_locales', ['en']);
    $flags = ['en' => '🇬🇧', 'vi' => '🇻🇳'];
@endphp

<div x-data="{ open: false }" class="relative flex items-center" @click.away="open = false">
    {{-- Toggle button --}}
    <button
        @click="open = !open"
        type="button"
        class="flex items-center gap-1.5 px-2 py-1.5 rounded-md text-sm font-medium text-zinc-600 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-700 transition-colors duration-150 focus:outline-none"
        aria-label="{{ __('ui.language.switcher_label') }}"
    >
        <span class="text-base leading-none">{{ $flags[$currentLocale] ?? '🌐' }}</span>
        <span class="hidden sm:inline uppercase text-xs tracking-wide">{{ $currentLocale }}</span>
        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    {{-- Dropdown --}}
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
        class="{{ $dropdown ? 'left-0' : 'right-0' }} absolute top-full mt-1 w-36 rounded-lg bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 shadow-lg z-50 overflow-hidden"
    >
        @foreach($locales as $locale)
            <a
                href="{{ route('language.switch', $locale) }}"
                class="flex items-center gap-2.5 px-3 py-2 text-sm text-zinc-700 dark:text-zinc-200 hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors duration-100
                    {{ $locale === $currentLocale ? 'bg-zinc-50 dark:bg-zinc-700 font-semibold' : '' }}"
            >
                <span class="text-base">{{ $flags[$locale] ?? '🌐' }}</span>
                <span>{{ __('ui.language.' . $locale) }}</span>
                @if($locale === $currentLocale)
                    <svg class="ml-auto w-3.5 h-3.5 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                @endif
            </a>
        @endforeach
    </div>
</div>
