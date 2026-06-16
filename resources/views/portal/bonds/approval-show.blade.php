@extends('layouts.portal')

@section('title', __('ui.review'))
@section('page_title', __('ui.bonds'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.bonds') . ' / ' . __('ui.bonds_approval') . ' / ' . __('ui.review'))

@section('content')
    @php
        $statusTone = match ($bond->status) {
            'approved', 'paid' => 'bg-emerald-50 text-emerald-800 ring-emerald-100',
            'needs_response', 'pending_approval' => 'bg-amber-50 text-amber-800 ring-amber-100',
            default => 'bg-slate-100 text-slate-700 ring-slate-200',
        };

        $bondDetails = [
            __('ui.bond_type') => __("ui.{$bond->type}"),
            __('ui.bond_number') => $bond->bond_number,
            __('ui.bond_value') => number_format((float) $bond->value, 2) . ' ' . __('ui.sar'),
            __('ui.due_type') => __("ui.{$bond->due_type}"),
            __('ui.gregorian_due') => $bond->gregorian_due_date->format('Y/m/d'),
            __('ui.hijri_due') => $bond->hijri_due_date ?: '-',
            __('ui.issue_country') => $bond->issue_country,
            __('ui.issue_city') => $bond->issue_city ?: '-',
            __('ui.payment_country') => $bond->payment_country,
            __('ui.payment_city') => $bond->payment_city ?: '-',
            __('ui.approval_period') => $bond->approval_period_days,
            __('ui.created_at') => $bond->created_at?->format('Y/m/d H:i') ?: '-',
        ];
    @endphp

    <section class="mx-auto max-w-6xl">
        @include('portal.bonds.partials.tabs')

        <div class="portal-surface mt-6 overflow-hidden">
            <div class="border-b border-slate-200 bg-slate-50 px-5 py-5">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <p class="portal-section-kicker">{{ __('ui.bonds_approval') }}</p>
                        <h2 class="mt-2 text-2xl font-black text-slate-950">{{ __('ui.review') }}</h2>
                        <p class="mt-2 font-mono text-sm font-bold text-slate-500">{{ $bond->bond_number }}</p>
                    </div>
                    <div class="rounded-lg border border-primary-100 bg-white px-5 py-4 text-start shadow-sm">
                        <p class="text-xs font-black uppercase text-slate-500">{{ __('ui.total') }}</p>
                        <p class="mt-1 text-2xl font-black text-primary-800">{{ number_format((float) $bond->value, 2) }} {{ __('ui.sar') }}</p>
                        <span class="portal-pill mt-3 inline-flex ring-1 {{ $statusTone }}">{{ __("ui.{$bond->status}") }}</span>
                    </div>
                </div>
            </div>

            <div class="grid gap-5 p-5 lg:grid-cols-[0.8fr_1.2fr]">
                <div class="space-y-5">
                    <section class="rounded-lg border border-slate-200 bg-white p-5">
                        <p class="portal-section-kicker">{{ __('ui.issuer') }}</p>
                        <h3 class="mt-2 text-lg font-black text-slate-950">{{ $bond->owner->name }}</h3>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between gap-4">
                                <dt class="font-bold text-slate-500">{{ __('ui.national_id') }}</dt>
                                <dd class="font-black text-slate-900">{{ $bond->owner->national_id }}</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="font-bold text-slate-500">{{ __('ui.mobile') }}</dt>
                                <dd class="font-black text-slate-900">{{ $bond->owner->phone ?: '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="font-bold text-slate-500">{{ __('ui.email') }}</dt>
                                <dd class="break-all font-black text-slate-900">{{ $bond->owner->email }}</dd>
                            </div>
                        </dl>
                    </section>

                    <section class="rounded-lg border border-slate-200 bg-slate-50 p-5">
                        <p class="portal-section-kicker">{{ __('ui.issuer_information') }}</p>
                        <h3 class="mt-2 text-lg font-black text-slate-950">{{ $bond->issuer?->name ?? '-' }}</h3>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between gap-4">
                                <dt class="font-bold text-slate-500">{{ __('ui.national_id') }}</dt>
                                <dd class="font-black text-slate-900">{{ $bond->issuer?->national_id ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="font-bold text-slate-500">{{ __('ui.mobile') }}</dt>
                                <dd class="font-black text-slate-900">{{ $bond->issuer?->phone ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="font-bold text-slate-500">{{ __('ui.email') }}</dt>
                                <dd class="break-all font-black text-slate-900">{{ $bond->issuer?->email ?? '-' }}</dd>
                            </div>
                        </dl>
                    </section>
                </div>

                <div class="space-y-5">
                    <section class="rounded-lg border border-slate-200 bg-white p-5">
                        <p class="portal-section-kicker">{{ __('ui.bond_information') }}</p>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            @foreach ($bondDetails as $label => $value)
                                <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-4">
                                    <p class="text-xs font-black text-slate-500">{{ $label }}</p>
                                    <p class="mt-2 font-black text-slate-950">{{ $value }}</p>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="rounded-lg border border-slate-200 bg-white p-5">
                        <p class="portal-section-kicker">{{ __('ui.reason') }}</p>
                        <p class="mt-3 min-h-20 rounded-lg bg-slate-50 p-4 text-sm font-semibold leading-6 text-slate-700">
                            {{ $bond->reason ?: '-' }}
                        </p>
                    </section>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-200 bg-slate-50 px-5 py-4">
                <a href="{{ route('bonds.approval') }}" class="portal-btn-secondary">{{ __('ui.previous') }}</a>
                <form method="POST" action="{{ route('bonds.approve', $bond) }}">
                    @csrf
                    @method('PATCH')
                    <button class="portal-btn-primary">{{ __('ui.approve') }}</button>
                </form>
            </div>
        </div>
    </section>
@endsection
