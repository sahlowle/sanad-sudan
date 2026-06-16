@php
    $isRtl = app()->getLocale() === 'ar';
    $title = trim($__env->yieldContent('title')) ?: __('ui.app_name');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen portal-frame font-sans text-slate-950 antialiased">
        <div class="min-h-screen">
            <div class="flex min-h-screen flex-col lg:flex-row">
                @include('partials.portal-sidebar')

                <div class="flex min-w-0 flex-1 flex-col">
                    @include('partials.portal-topbar')

                    <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                        @if (session('status'))
                            <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-black text-emerald-800 shadow-sm">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-black text-rose-800 shadow-sm">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        @yield('content')
                    </main>

                    @include('partials.portal-footer')
                </div>
            </div>
        </div>
    </body>
</html>
