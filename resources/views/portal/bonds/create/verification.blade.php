@extends('layouts.portal')

@section('title', __('ui.verification'))
@section('page_title', __('ui.create_bond'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.create_bond') . ' / ' . __('ui.verification'))

@section('content')
    <section class="mx-auto max-w-6xl">
        @include('portal.bonds.create.partials.steps', ['current' => 4])

        <div class="grid gap-5 rounded-lg bg-white p-5 shadow-sm ring-1 ring-slate-200 lg:grid-cols-[1fr_360px]">
            <div>
                <h2 class="text-xl font-black text-primary-800">{{ __('ui.verification') }}</h2>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600">{{ __('ui.approve_in_app') }}</p>
                <label class="mt-6 block max-w-md">
                    <span class="text-sm font-black text-slate-700">{{ __('ui.confirmation_code') }}</span>
                    <input value="42" class="mt-2 w-full rounded-md border border-slate-300 bg-white px-4 py-3 text-center text-3xl font-black tracking-[0.4em] text-primary-800 outline-none focus:border-primary-500 focus:ring-4 focus:ring-primary-100">
                </label>
            </div>
            <aside class="rounded-lg bg-slate-950 p-6 text-center text-white">
                <p class="text-sm font-bold text-slate-300">{{ __('ui.request_number') }}</p>
                <p class="mt-4 text-7xl font-black text-amber-200">42</p>
                <p class="mt-4 text-sm leading-6 text-slate-300">{{ __('ui.simulation_only') }}</p>
            </aside>
        </div>

        <div class="mt-5 flex flex-wrap justify-end gap-3">
            <a href="{{ route('bonds.create.issuer') }}" class="rounded-md border border-slate-200 bg-white px-5 py-3 text-sm font-black text-slate-700 transition hover:bg-slate-50">{{ __('ui.previous') }}</a>
            <a href="{{ route('bonds.create.review') }}" class="rounded-md bg-primary-700 px-5 py-3 text-sm font-black text-white transition hover:bg-primary-800">{{ __('ui.next') }}</a>
        </div>
    </section>
@endsection
