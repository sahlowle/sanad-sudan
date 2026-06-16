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
        <main class="min-h-screen bg-[radial-gradient(circle_at_top_left,rgba(54,114,245,0.38),transparent_32rem),linear-gradient(135deg,#020617_0%,#0f172a_54%,#102552_100%)]">
            <div class="mx-auto flex min-h-screen max-w-7xl flex-col px-4 py-6 sm:px-6 lg:px-8">
                <header class="flex items-center justify-between gap-4">
                    <a href="{{ route('login') }}" class="flex min-w-0 items-center gap-3">
                        <span class="grid size-12 place-items-center rounded-lg bg-white text-lg font-black text-primary-800 shadow-sm">S</span>
                        <span class="min-w-0">
                            <span class="block truncate text-xl font-black">{{ __('ui.app_name') }}</span>
                            <span class="block truncate text-xs font-bold text-primary-200">{{ __('ui.app_caption') }}</span>
                        </span>
                    </a>
                    <a href="{{ route('locale.switch', $targetLocale) }}" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-white/15 bg-white/10 px-3 py-2 text-sm font-black text-white transition hover:bg-white/20">
                        {{ __('ui.language') }}
                    </a>
                </header>

                <section class="grid flex-1 items-center gap-8 py-12 lg:grid-cols-[0.85fr_1.15fr]">
                    <div class="max-w-xl">
                        <p class="text-sm font-black uppercase text-primary-200">{{ __('ui.nafath_concept') }}</p>
                        <h1 class="mt-5 text-4xl font-black leading-tight sm:text-5xl">{{ __('ui.login') }} - {{ __('ui.app_name') }}</h1>
                        <p class="mt-5 text-lg font-semibold leading-8 text-slate-200">{{ __('ui.login_intro') }}</p>
                        <p class="mt-6 inline-flex rounded-lg border border-primary-200/30 bg-white/10 px-4 py-3 text-sm font-black text-primary-100 backdrop-blur">
                            {{ __('ui.simulation_only') }}
                        </p>
                    </div>

                    <div class="grid gap-4 lg:grid-cols-[1.05fr_0.95fr]">
                        <form action="{{ route('login.post') }}" method="POST" class="rounded-lg border border-white/10 bg-white p-6 text-slate-950 shadow-2xl shadow-primary-950/40">
                            @csrf
                            <div class="flex items-center justify-between gap-3">
                                <span class="portal-icon bg-primary-700 text-white ring-1 ring-primary-500">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 9a7 7 0 0 1 14 0" />
                                    </svg>
                                </span>
                                <span class="portal-pill bg-primary-50 text-primary-800 ring-primary-100">{{ __('ui.national_id') }}</span>
                            </div>
                            <label class="mt-8 block portal-label" for="national-id">{{ __('ui.national_id') }}</label>
                            <input id="national-id" name="national_id" value="2611524188" class="portal-field text-base">

                            @error('national_id')
                                <span class="mt-2 block text-sm font-black text-rose-600">{{ $message }}</span>
                            @enderror

                            <button type="submit" class="portal-btn-primary mt-6 w-full">
                                {{ __('ui.send_request') }}
                            </button>
                        </form>

                        <div class="rounded-lg border border-white/15 bg-white/10 p-6 text-white shadow-xl backdrop-blur">
                            <div class="flex items-center justify-between gap-3">
                                <span class="portal-icon border-white/15 bg-white/10 text-primary-100">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                </span>
                                <span class="portal-pill bg-white/10 text-primary-100 ring-white/15">{{ __('ui.app_confirmation') }}</span>
                            </div>
                            <div class="mt-8 rounded-lg border border-white/10 bg-slate-950/40 p-5 text-center">
                                <p class="text-sm font-black text-slate-300">{{ __('ui.request_number') }}</p>
                                <p class="mt-2 text-6xl font-black text-primary-100">42</p>
                            </div>
                            <p class="mt-5 text-sm font-semibold leading-6 text-slate-200">{{ __('ui.approve_in_app') }}</p>
                            <a href="{{ route('dashboard') }}" class="mt-5 flex min-h-11 w-full items-center justify-center rounded-lg border border-white/20 px-4 py-3 text-sm font-black transition hover:bg-white/10">
                                {{ __('ui.dashboard') }}
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </body>
</html>
