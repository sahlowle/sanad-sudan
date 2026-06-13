@php
    $targetLocale = app()->getLocale() === 'ar' ? 'en' : 'ar';
@endphp

<header class="border-b border-slate-200 bg-white/90 backdrop-blur">
    <div class="flex flex-col gap-4 px-4 py-4 sm:px-6 lg:px-8 xl:flex-row xl:items-center xl:justify-between">
        <div>
            <p class="text-xs font-medium text-slate-400">@yield('breadcrumb', __('ui.home'))</p>
            <h1 class="mt-1 text-2xl font-semibold text-primary-800">@yield('page_title', __('ui.dashboard'))</h1>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('locale.switch', $targetLocale) }}" class="rounded-md border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-primary-300 hover:text-primary-700">
                {{ __('ui.language') }}
            </a>
            <div class="flex items-center gap-3 rounded-full bg-slate-100 px-3 py-2">
                <span class="grid size-9 place-items-center rounded-full bg-white text-sm font-bold text-primary-700 ring-1 ring-slate-200">س</span>
                <span class="text-sm font-medium text-slate-700">{{ __('ui.user_name') }}</span>
            </div>
        </div>
    </div>
</header>
