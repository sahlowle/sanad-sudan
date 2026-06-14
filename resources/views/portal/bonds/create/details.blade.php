@extends('layouts.portal')

@section('title', __('ui.bond_information'))
@section('page_title', __('ui.create_bond'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.create_bond') . ' / ' . __('ui.bond_information'))

@section('content')
    <section class="mx-auto max-w-6xl">
        @include('portal.bonds.create.partials.steps', ['current' => 2])

        <div class="portal-surface">
            <div class="p-5">
                <div>
                    <p class="portal-section-kicker">{{ __('ui.create_bond') }}</p>
                    <h2 class="portal-section-title">{{ __('ui.bond_information') }}</h2>
                </div>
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
                            <span class="portal-label">{{ $label }}</span>
                            <input value="{{ $value }}" class="portal-field">
                        </label>
                    @endforeach
                    <label class="block lg:col-span-2">
                        <span class="portal-label">{{ __('ui.reason') }}</span>
                        <input placeholder="{{ __('ui.reason') }}" class="portal-field">
                    </label>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 p-5">
                <a href="{{ route('bonds.create.type') }}" class="portal-btn-secondary">{{ __('ui.previous') }}</a>
                <a href="{{ route('bonds.create.issuer') }}" class="portal-btn-primary">{{ __('ui.next') }}</a>
            </div>
        </div>
    </section>
@endsection
