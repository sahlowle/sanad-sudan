@extends('layouts.portal')

@section('title', __('ui.issuer_information'))
@section('page_title', __('ui.create_bond'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.create_bond') . ' / ' . __('ui.issuer_information'))

@section('content')
    <section class="mx-auto max-w-6xl">
        @include('portal.bonds.create.partials.steps', ['current' => 3])

        <div class="rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
            <div class="p-5">
                <h2 class="text-xl font-black text-primary-800">{{ __('ui.issuer_information') }}</h2>
                <div class="mt-6 grid gap-5 lg:grid-cols-2">
                    <label class="block">
                        <span class="text-sm font-black text-slate-700">{{ __('ui.national_id') }}</span>
                        <input placeholder="{{ __('ui.national_id') }}" class="mt-2 w-full rounded-md border border-slate-300 bg-white px-4 py-3 text-slate-700 outline-none focus:border-primary-500 focus:ring-4 focus:ring-primary-100">
                    </label>
                    <label class="block">
                        <span class="text-sm font-black text-slate-700">{{ __('ui.mobile') }}</span>
                        <input placeholder="{{ __('ui.mobile') }}" class="mt-2 w-full rounded-md border border-slate-300 bg-white px-4 py-3 text-slate-700 outline-none focus:border-primary-500 focus:ring-4 focus:ring-primary-100">
                        <span class="mt-2 block text-xs font-semibold text-slate-500">{{ __('ui.masked_mobile') }}</span>
                    </label>
                    <label class="block lg:col-span-2">
                        <span class="text-sm font-black text-slate-700">{{ __('ui.issuer_name') }}</span>
                        <input value="{{ __('ui.issuer_name_hint') }}" class="mt-2 w-full rounded-md border border-slate-300 bg-slate-50 px-4 py-3 text-slate-500 outline-none">
                    </label>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 p-5">
                <a href="{{ route('bonds.create.details') }}" class="rounded-md border border-slate-200 px-5 py-3 text-sm font-black text-slate-700 transition hover:bg-slate-50">{{ __('ui.previous') }}</a>
                <a href="{{ route('bonds.create.verification') }}" class="rounded-md bg-primary-700 px-5 py-3 text-sm font-black text-white transition hover:bg-primary-800">{{ __('ui.next') }}</a>
            </div>
        </div>
    </section>
@endsection
