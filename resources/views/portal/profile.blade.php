@extends('layouts.portal')

@section('title', __('ui.profile'))
@section('page_title', __('ui.profile'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.profile'))

@section('content')
    <section class="mx-auto max-w-4xl rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <div class="grid gap-8 lg:grid-cols-[240px_1fr]">
            <aside class="text-center">
                <div class="mx-auto grid size-36 place-items-center rounded-full bg-slate-100 ring-8 ring-slate-50">
                    <span class="text-6xl font-black text-slate-400">س</span>
                </div>
                <h2 class="mt-4 text-2xl font-black text-slate-900">{{ __('ui.user_name') }}</h2>
                <p class="mt-2 text-sm font-semibold text-amber-700">{{ __('ui.saudi_arabia') }}</p>
                <p class="mt-4 rounded-md bg-primary-50 px-3 py-2 text-sm font-bold text-primary-800">{{ __('ui.profile_note') }}</p>
            </aside>

            <div class="grid gap-4">
                @foreach ([
                    __('ui.national_id') => '2611524188',
                    __('ui.mobile') => '0533952671',
                    __('ui.country') => __('ui.sudan'),
                    __('ui.iban') => 'SA03 8000 0000 6080 1016 7519',
                ] as $label => $value)
                    <label class="block">
                        <span class="text-sm font-black text-slate-700">{{ $label }}</span>
                        <input value="{{ $value }}" class="mt-2 w-full rounded-md border border-slate-300 bg-white px-4 py-3 text-slate-600 outline-none focus:border-primary-500 focus:ring-4 focus:ring-primary-100">
                    </label>
                @endforeach

                <div class="mt-2 flex flex-wrap gap-3">
                    <button class="rounded-md bg-primary-700 px-5 py-3 text-sm font-black text-white transition hover:bg-primary-800">{{ __('ui.save') }}</button>
                    <button class="rounded-md border border-rose-200 px-5 py-3 text-sm font-black text-rose-700 transition hover:bg-rose-50">{{ __('ui.cancel') }}</button>
                </div>
            </div>
        </div>
    </section>
@endsection
