@extends('layouts.portal')

@section('title', __('ui.bond_information'))
@section('page_title', __('ui.create_bond'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.create_bond') . ' / ' . __('ui.bond_information'))

@section('content')
    <section class="mx-auto max-w-6xl">
        @include('portal.bonds.create.partials.steps', ['current' => 2])

        <div class="rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
            <div class="p-5">
                <h2 class="text-xl font-black text-primary-800">{{ __('ui.bond_information') }}</h2>
                <div class="mt-6 grid gap-5 lg:grid-cols-2">
                    @foreach ([
                        __('ui.issue_country') => __('ui.saudi_arabia'),
                        __('ui.payment_country') => __('ui.saudi_arabia'),
                        __('ui.issue_city') => __('ui.select_from_list'),
                        __('ui.payment_city') => __('ui.select_from_list'),
                        __('ui.approval_period') => __('ui.select_from_list'),
                        __('ui.currency') => __('ui.sar'),
                        __('ui.bond_value') => '1',
                        __('ui.due_type') => __('ui.fixed_date'),
                        __('ui.gregorian_due') => '2026-04-14',
                        __('ui.hijri_due') => '1447/10/26',
                    ] as $label => $value)
                        <label class="block">
                            <span class="text-sm font-black text-slate-700">{{ $label }}</span>
                            <input value="{{ $value }}" class="mt-2 w-full rounded-md border border-slate-300 bg-white px-4 py-3 text-slate-700 outline-none focus:border-primary-500 focus:ring-4 focus:ring-primary-100">
                        </label>
                    @endforeach
                    <label class="block lg:col-span-2">
                        <span class="text-sm font-black text-slate-700">{{ __('ui.reason') }}</span>
                        <input placeholder="{{ __('ui.reason') }}" class="mt-2 w-full rounded-md border border-slate-300 bg-white px-4 py-3 text-slate-700 outline-none focus:border-primary-500 focus:ring-4 focus:ring-primary-100">
                    </label>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 p-5">
                <a href="{{ route('bonds.create.type') }}" class="rounded-md border border-slate-200 px-5 py-3 text-sm font-black text-slate-700 transition hover:bg-slate-50">{{ __('ui.previous') }}</a>
                <a href="{{ route('bonds.create.issuer') }}" class="rounded-md bg-primary-700 px-5 py-3 text-sm font-black text-white transition hover:bg-primary-800">{{ __('ui.next') }}</a>
            </div>
        </div>
    </section>
@endsection
