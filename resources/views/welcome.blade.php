@php
    $isRtl = app()->getLocale() === 'ar';
    $targetLocale = app()->getLocale() === 'ar' ? 'en' : 'ar';
    $title = __('ui.app_name');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen portal-frame font-sans text-slate-950 antialiased">
        <main class="mx-auto flex min-h-screen max-w-6xl flex-col px-4 py-6 sm:px-6 lg:px-8">
            <header class="flex items-center justify-between">
                <a href="{{ route('login') }}" class="flex items-center gap-3">
                    <span class="grid size-12 place-items-center rounded-lg bg-primary-700 text-lg font-black text-white shadow-sm shadow-primary-900/20">س</span>
                    <span>
                        <span class="block text-xl font-black text-slate-950">{{ __('ui.app_name') }}</span>
                        <span class="block text-xs font-semibold text-primary-700">{{ __('ui.app_caption') }}</span>
                    </span>
                </a>
                <a href="{{ route('locale.switch', $targetLocale) }}" class="portal-btn-secondary px-3 py-2">
                    {{ __('ui.language') }}
                </a>
            </header>

            <section class="grid flex-1 items-center gap-8 py-12 lg:grid-cols-[0.95fr_1.05fr]">
                <div>
                    <p class="portal-section-kicker">{{ __('ui.executive_bonds') }}</p>
                    <h1 class="mt-4 text-4xl font-black leading-tight text-slate-950 sm:text-5xl">{{ __('ui.app_name') }}</h1>
                    <p class="mt-5 max-w-2xl text-lg font-semibold leading-8 text-slate-600">{{ __('ui.login_intro') }}</p>
                    <a href="{{ route('login') }}" class="portal-btn-primary mt-6">
                        {{ __('ui.login') }}
                    </a>
                </div>

                <div class="portal-surface grid gap-4 p-5 sm:grid-cols-3">
                    @foreach ([
                        __('ui.open_bonds') => '0',
                        __('ui.paid_bonds') => '1',
                        __('ui.paid_value') => '4,414',
                    ] as $label => $value)
                        <article class="rounded-lg border border-slate-200 bg-slate-50/80 p-4">
                            <p class="text-sm font-bold text-slate-500">{{ $label }}</p>
                            <p class="mt-3 text-3xl font-black text-slate-950">{{ $value }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        </main>
    </body>
</html>
