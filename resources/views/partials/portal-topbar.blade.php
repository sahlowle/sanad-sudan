@php
    $targetLocale = app()->getLocale() === 'ar' ? 'en' : 'ar';
@endphp

{{-- <div class="bg-primary-600 py-2 d-sm-block d-none">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center text-white">
            <!-- Right side: Sudan + flag -->
            <div class="d-flex align-items-center">
                <img src="{{ asset('images/flag_sudan.png') }}" alt="علم السودان" class="me-2" style="height:22px">
                <span class="fw-semibold mx-2">جمهورية السودان</span>
            </div>
            <!-- Center: Platform title -->
            <div class="text-center flex-grow-1">
                <p class="d-inline-block bg-white-13 py-1 px-4 rounded-pill mb-0 fw-normal text-white">
                    <i class="ri-headphone-fill"></i>&nbsp;66888
                </p>
            </div>
            <!-- Left side: Ministry + logo -->
            <div class="d-flex align-items-center">
                <img src="{{ asset('images/logo_ministry.png') }}" alt="شعار الوزارة" class="ms-2" style="height:24px">
                <span class="fw-semibold ms-2">وزارة التحول الرقمي والاتصالات</span>
            </div>
        </div>
    </div>
</div> --}}

<header class="sticky top-0 z-20 border-b border-slate-200/80 bg-white/90 backdrop-blur">
    <div class="flex flex-col gap-4 px-4 py-4 sm:px-6 lg:px-8 xl:flex-row xl:items-center xl:justify-between">
        <div>
            <p class="text-xs font-bold text-slate-500">@yield('breadcrumb', __('ui.home'))</p>
            <h1 class="mt-1 text-2xl font-black tracking-normal text-slate-950">@yield('page_title', __('ui.dashboard'))
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('locale.switch', $targetLocale) }}" class="portal-btn-secondary px-3 py-2">
                {{ __('ui.language') }}
            </a>
            <div class="flex items-center gap-3 rounded-full border border-slate-200 bg-white px-3 py-2 shadow-sm">
                <span
                    class="grid size-9 place-items-center rounded-full bg-primary-50 text-sm font-black text-primary-700 ring-1 ring-primary-100">س</span>
                <span class="text-sm font-bold text-slate-700">
                    {{ Auth::user()->name }}
                </span>
            </div>
        </div>
    </div>
</header>