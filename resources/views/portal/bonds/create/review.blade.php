@extends('layouts.portal')

@section('title', __('ui.review'))
@section('page_title', __('ui.create_bond'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.create_bond') . ' / ' . __('ui.review'))

@section('content')
    <section class="mx-auto max-w-6xl">
        @include('portal.bonds.create.partials.steps', ['current' => 5])

        <div class="rounded-lg bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-xl font-black text-primary-800">{{ __('ui.review') }}</h2>
            <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ([
                    __('ui.bond_type') => __('ui.individual'),
                    __('ui.bond_value') => '1 ' . __('ui.sar'),
                    __('ui.issue_country') => __('ui.saudi_arabia'),
                    __('ui.payment_country') => __('ui.saudi_arabia'),
                    __('ui.gregorian_due') => '2026-04-14',
                    __('ui.issuer_name') => __('ui.issuer_name_hint'),
                    __('ui.national_id') => '2611524188',
                    __('ui.mobile') => '051234xxxx',
                    __('ui.status') => __('ui.draft'),
                ] as $label => $value)
                    <div class="rounded-md border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-black text-slate-500">{{ $label }}</p>
                        <p class="mt-2 font-black text-slate-950">{{ $value }}</p>
                    </div>
                @endforeach
            </div>
            <div class="mt-6 flex flex-wrap justify-end gap-3">
                <a href="{{ route('bonds.create.verification') }}" class="rounded-md border border-slate-200 px-5 py-3 text-sm font-black text-slate-700 transition hover:bg-slate-50">{{ __('ui.previous') }}</a>
                <a href="{{ route('bonds.issued') }}" class="rounded-md bg-primary-700 px-5 py-3 text-sm font-black text-white transition hover:bg-primary-800">{{ __('ui.save') }}</a>
            </div>
        </div>
    </section>
@endsection
