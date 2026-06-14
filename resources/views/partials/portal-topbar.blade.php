@php
    $targetLocale = app()->getLocale() === 'ar' ? 'en' : 'ar';
@endphp

<header class="sticky top-0 z-20 border-b border-slate-200/80 bg-white/90 backdrop-blur">
    <div class="flex flex-col gap-4 px-4 py-4 sm:px-6 lg:px-8 xl:flex-row xl:items-center xl:justify-between">
        <div>
            <p class="text-xs font-bold text-slate-500">@yield('breadcrumb', __('ui.home'))</p>
            <h1 class="mt-1 text-2xl font-black tracking-normal text-slate-950">@yield('page_title', __('ui.dashboard'))</h1>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('locale.switch', $targetLocale) }}" class="portal-btn-secondary px-3 py-2">
                {{ __('ui.language') }}
            </a>
            <div class="flex items-center gap-3 rounded-full border border-slate-200 bg-white px-3 py-2 shadow-sm">
                <span class="grid size-9 place-items-center rounded-full bg-primary-50 text-sm font-black text-primary-700 ring-1 ring-primary-100">س</span>
                <span class="text-sm font-bold text-slate-700">{{ __('ui.user_name') }}</span>
            </div>
        </div>
    </div>
</header>
