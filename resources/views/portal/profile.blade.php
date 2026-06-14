@extends('layouts.portal')

@section('title', __('ui.profile'))
@section('page_title', __('ui.profile'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.profile'))

@section('content')
    <section class="portal-surface mx-auto max-w-4xl p-6">
        <div class="grid gap-8 lg:grid-cols-[240px_1fr]">
            <aside class="text-center">
                <div class="mx-auto grid size-36 place-items-center rounded-full bg-primary-50 ring-8 ring-slate-50">
                    <span class="text-6xl font-black text-primary-700">س</span>
                </div>
                <h2 class="mt-4 text-2xl font-black text-slate-900">{{ __('ui.user_name') }}</h2>
                <p class="mt-2 text-sm font-semibold text-slate-500">{{ __('ui.saudi_arabia') }}</p>
                <p class="mt-4 rounded-lg border border-primary-100 bg-primary-50 px-3 py-2 text-sm font-bold text-primary-800">{{ __('ui.profile_note') }}</p>
            </aside>

            <div class="grid gap-4">
                @foreach ([
                    __('ui.national_id') => '2611524188',
                    __('ui.mobile') => '0533952671',
                    __('ui.country') => __('ui.sudan'),
                    __('ui.iban') => 'SA03 8000 0000 6080 1016 7519',
                ] as $label => $value)
                    <label class="block">
                        <span class="portal-label">{{ $label }}</span>
                        <input value="{{ $value }}" class="portal-field">
                    </label>
                @endforeach

                <div class="mt-2 flex flex-wrap gap-3">
                    <button class="portal-btn-primary">{{ __('ui.save') }}</button>
                    <button class="portal-btn-danger">{{ __('ui.cancel') }}</button>
                </div>
            </div>
        </div>
    </section>
@endsection
