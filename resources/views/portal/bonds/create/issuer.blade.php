@extends('layouts.portal')

@section('title', __('ui.issuer_information'))
@section('page_title', __('ui.create_bond'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.create_bond') . ' / ' . __('ui.issuer_information'))

@section('content')
    <section class="mx-auto max-w-6xl">
        @include('portal.bonds.create.partials.steps', ['current' => 3])

        <div class="portal-surface">
            <div class="p-5">
                <div>
                    <p class="portal-section-kicker">{{ __('ui.create_bond') }}</p>
                    <h2 class="portal-section-title">{{ __('ui.issuer_information') }}</h2>
                </div>
                <div class="mt-6 grid gap-5 lg:grid-cols-2">
                    <label class="block">
                        <span class="portal-label">{{ __('ui.national_id') }}</span>
                        <input placeholder="{{ __('ui.national_id') }}" class="portal-field">
                    </label>
                    <label class="block">
                        <span class="portal-label">{{ __('ui.mobile') }}</span>
                        <input placeholder="{{ __('ui.mobile') }}" class="portal-field">
                        <span class="mt-2 block text-xs font-semibold text-slate-500">{{ __('ui.masked_mobile') }}</span>
                    </label>
                    <label class="block lg:col-span-2">
                        <span class="portal-label">{{ __('ui.issuer_name') }}</span>
                        <input value="{{ __('ui.issuer_name_hint') }}" class="portal-field bg-slate-50 text-slate-500">
                    </label>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 p-5">
                <a href="{{ route('bonds.create.details') }}" class="portal-btn-secondary">{{ __('ui.previous') }}</a>
                <a href="{{ route('bonds.create.verification') }}" class="portal-btn-primary">{{ __('ui.next') }}</a>
            </div>
        </div>
    </section>
@endsection
