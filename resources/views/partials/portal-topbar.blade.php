@php
    $targetLocale = app()->getLocale() === 'ar' ? 'en' : 'ar';
@endphp

<header class="sticky top-0 z-20 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl">
    <div class="flex flex-col gap-4 px-4 py-4 sm:px-6 lg:px-8 xl:flex-row xl:items-center xl:justify-between">
        <div class="min-w-0">
            <p class="truncate text-xs font-black text-slate-500">@yield('breadcrumb', __('ui.home'))</p>
            <h1 class="mt-1 text-2xl font-black leading-tight text-slate-950">@yield('page_title', __('ui.dashboard'))</h1>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('locale.switch', $targetLocale) }}" class="portal-btn-secondary px-3 py-2">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18" />
                    <circle cx="12" cy="12" r="9" />
                </svg>
                {{ __('ui.language') }}
            </a>
            <div class="flex items-center gap-3 rounded-full border border-slate-200 bg-white px-3 py-2 shadow-sm shadow-slate-200/70">
                <span class="grid size-9 place-items-center rounded-full bg-primary-50 text-sm font-black text-primary-700 ring-1 ring-primary-100">S</span>
                <span class="max-w-44 truncate text-sm font-black text-slate-700">
                    {{ Auth::user()->name }}
                </span>
            </div>
        </div>
    </div>
</header>
