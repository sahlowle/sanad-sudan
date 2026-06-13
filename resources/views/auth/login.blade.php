@php
    $isRtl = app()->getLocale() === 'ar';
    $targetLocale = app()->getLocale() === 'ar' ? 'en' : 'ar';
    $title = __('ui.login');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-slate-950 font-sans text-white antialiased">
        <main class="relative min-h-screen overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,#1351d8_0,#0f172a_34%,#111827_68%,#020617_100%)]"></div>
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-300 via-primary-400 to-sky-400"></div>

            <div class="relative mx-auto flex min-h-screen max-w-7xl flex-col px-4 py-6 sm:px-6 lg:px-8">
                <header class="flex items-center justify-between">
                    <a href="{{ route('login') }}" class="flex items-center gap-3">
                        <span class="grid size-12 place-items-center rounded-md bg-white text-lg font-black text-primary-800">س</span>
                        <span>
                            <span class="block text-xl font-black">{{ __('ui.app_name') }}</span>
                            <span class="block text-xs font-semibold text-amber-200">{{ __('ui.app_caption') }}</span>
                        </span>
                    </a>
                    <a href="{{ route('locale.switch', $targetLocale) }}" class="rounded-md border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold text-white transition hover:bg-white/20">
                        {{ __('ui.language') }}
                    </a>
                </header>

                <section class="grid flex-1 items-center gap-8 py-12 lg:grid-cols-[0.95fr_1.05fr]">
                    <div class="max-w-xl">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-200">{{ __('ui.nafath_concept') }}</p>
                        <h1 class="mt-5 text-4xl font-black leading-tight sm:text-5xl">{{ __('ui.login') }} - {{ __('ui.app_name') }}</h1>
                        <p class="mt-5 text-lg leading-8 text-slate-200">{{ __('ui.login_intro') }}</p>
                        <p class="mt-4 inline-flex rounded-md border border-amber-200/30 bg-amber-200/10 px-4 py-3 text-sm font-semibold text-amber-100">{{ __('ui.simulation_only') }}</p>
                    </div>

                    <div class="grid gap-4 lg:grid-cols-2">
                        <div class="rounded-lg bg-white p-6 text-slate-950 shadow-2xl shadow-primary-950/40">
                            <div class="flex items-center justify-between">
                                <span class="grid size-10 place-items-center rounded-md bg-primary-700 text-sm font-black text-white">1</span>
                                <span class="rounded-full bg-primary-50 px-3 py-1 text-xs font-bold text-primary-800">{{ __('ui.national_id') }}</span>
                            </div>
                            <label class="mt-8 block text-sm font-bold text-slate-700" for="national-id">{{ __('ui.national_id') }}</label>
                            <input id="national-id" value="2611524188" class="mt-2 w-full rounded-md border border-slate-300 bg-white px-4 py-3 text-base font-semibold outline-none transition focus:border-primary-500 focus:ring-4 focus:ring-primary-100">
                            <a href="{{ route('dashboard') }}" class="mt-5 flex w-full items-center justify-center rounded-md bg-primary-700 px-4 py-3 text-sm font-bold text-white transition hover:bg-primary-800">
                                {{ __('ui.send_request') }}
                            </a>
                        </div>

                        <div class="rounded-lg border border-white/15 bg-white/10 p-6 text-white shadow-xl backdrop-blur">
                            <div class="flex items-center justify-between">
                                <span class="grid size-10 place-items-center rounded-md bg-amber-300 text-sm font-black text-slate-950">2</span>
                                <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-bold text-amber-100">{{ __('ui.app_confirmation') }}</span>
                            </div>
                            <div class="mt-8 rounded-lg border border-white/10 bg-slate-950/40 p-5 text-center">
                                <p class="text-sm text-slate-300">{{ __('ui.request_number') }}</p>
                                <p class="mt-2 text-6xl font-black text-amber-200">42</p>
                            </div>
                            <p class="mt-5 text-sm leading-6 text-slate-200">{{ __('ui.approve_in_app') }}</p>
                            <a href="{{ route('dashboard') }}" class="mt-5 flex w-full items-center justify-center rounded-md border border-white/20 px-4 py-3 text-sm font-bold transition hover:bg-white/10">
                                {{ __('ui.dashboard') }}
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </body>
</html>
