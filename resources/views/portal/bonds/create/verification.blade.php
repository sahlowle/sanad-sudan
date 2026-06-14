@extends('layouts.portal')

@section('title', __('ui.verification'))
@section('page_title', __('ui.create_bond'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.create_bond') . ' / ' . __('ui.verification'))

@section('content')
    <section class="mx-auto max-w-6xl">
        @include('portal.bonds.create.partials.steps', ['current' => 4])

        <div class="portal-surface grid gap-5 p-5 lg:grid-cols-[1fr_360px]">
            <div>
                <p class="portal-section-kicker">{{ __('ui.create_bond') }}</p>
                <h2 class="portal-section-title">{{ __('ui.verification') }}</h2>
                <p class="mt-3 max-w-2xl text-sm font-semibold leading-7 text-slate-600">{{ __('ui.approve_in_app') }}</p>
                <label class="mt-6 block max-w-md">
                    <span class="portal-label">{{ __('ui.confirmation_code') }}</span>
                    <input value="42" class="portal-field text-center text-3xl font-black tracking-[0.35em] text-primary-800">
                </label>
            </div>
            <aside class="rounded-lg bg-slate-950 p-6 text-center text-white shadow-sm">
                <p class="text-sm font-bold text-slate-300">{{ __('ui.request_number') }}</p>
                <p class="mt-4 text-7xl font-black text-amber-200">42</p>
                <p class="mt-4 text-sm leading-6 text-slate-300">{{ __('ui.simulation_only') }}</p>
            </aside>
        </div>

        <div class="mt-5 flex flex-wrap justify-end gap-3">
            <a href="{{ route('bonds.create.issuer') }}" class="portal-btn-secondary">{{ __('ui.previous') }}</a>
            <a href="{{ route('bonds.create.review') }}" class="portal-btn-primary">{{ __('ui.next') }}</a>
        </div>
    </section>
@endsection
