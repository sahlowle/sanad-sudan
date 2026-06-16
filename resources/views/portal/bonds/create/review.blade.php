@extends('layouts.portal')

@section('title', __('ui.review'))
@section('page_title', __('ui.create_bond'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.create_bond') . ' / ' . __('ui.review'))

@section('content')
    <section class="portal-page-stack">
        @include('portal.bonds.create.partials.steps', ['current' => 4])

        <form method="POST" action="{{ route('bonds.create.store') }}" class="portal-surface overflow-hidden">
            @csrf
            <div class="portal-panel-heading">
                <div>
                    <p class="portal-section-kicker">{{ __('ui.create_bond') }}</p>
                    <h2 class="portal-section-title mt-1">{{ __('ui.review') }}</h2>
                </div>
            </div>
            <div class="grid gap-4 p-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ([
                    __('ui.bond_type') => __("ui.{$wizard['type']}"),
                    __('ui.bond_value') => number_format((float) $wizard['details']['value'], 2) . ' ' . __('ui.sar'),
                    __('ui.issue_country') => $wizard['details']['issue_country'],
                    __('ui.payment_country') => $wizard['details']['payment_country'],
                    __('ui.gregorian_due') => $wizard['details']['gregorian_due_date'],
                    __('ui.issuer_name') => $wizard['issuer']['issuer_name'],
                    __('ui.national_id') => $wizard['issuer']['issuer_national_id'],
                    __('ui.mobile') => $wizard['issuer']['issuer_phone'],
                    __('ui.status') => __('ui.pending_approval'),
                ] as $label => $value)
                    <div class="portal-data-card">
                        <p class="text-xs font-black uppercase text-slate-500">{{ $label }}</p>
                        <p class="mt-2 break-words font-black text-slate-950">{{ $value }}</p>
                    </div>
                @endforeach
            </div>
            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 bg-slate-50/80 p-5">
                <a href="{{ route('bonds.create.issuer') }}" class="portal-btn-secondary">{{ __('ui.previous') }}</a>
                <button class="portal-btn-primary">{{ __('ui.save') }}</button>
            </div>
        </form>
    </section>
@endsection
