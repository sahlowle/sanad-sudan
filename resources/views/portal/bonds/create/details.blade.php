@extends('layouts.portal')

@section('title', __('ui.bond_information'))
@section('page_title', __('ui.create_bond'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.create_bond') . ' / ' . __('ui.bond_information'))

@section('content')
    <section class="mx-auto max-w-6xl">
        @include('portal.bonds.create.partials.steps', ['current' => 2])

        <form method="POST" action="{{ route('bonds.create.details.store') }}" class="portal-surface">
            @csrf
            <div class="p-5">
                <div>
                    <p class="portal-section-kicker">{{ __('ui.create_bond') }}</p>
                    <h2 class="portal-section-title">{{ __('ui.bond_information') }}</h2>
                </div>
                <div class="mt-6 grid gap-5 lg:grid-cols-2">
                    @foreach ([
                        ['label' => __('ui.issue_country'), 'name' => 'issue_country', 'value' => $wizard['details']['issue_country']],
                        ['label' => __('ui.payment_country'), 'name' => 'payment_country', 'value' => $wizard['details']['payment_country']],
                        ['label' => __('ui.issue_city'), 'name' => 'issue_city', 'value' => $wizard['details']['issue_city']],
                        ['label' => __('ui.payment_city'), 'name' => 'payment_city', 'value' => $wizard['details']['payment_city']],
                        ['label' => __('ui.approval_period'), 'name' => 'approval_period_days', 'value' => $wizard['details']['approval_period_days']],
                        ['label' => __('ui.currency'), 'name' => 'currency', 'value' => $wizard['details']['currency']],
                        ['label' => __('ui.bond_value'), 'name' => 'value', 'value' => $wizard['details']['value']],
                        ['label' => __('ui.due_type'), 'name' => 'due_type', 'value' => $wizard['details']['due_type']],
                        ['label' => __('ui.gregorian_due'), 'name' => 'gregorian_due_date', 'value' => $wizard['details']['gregorian_due_date']],
                        ['label' => __('ui.hijri_due'), 'name' => 'hijri_due_date', 'value' => $wizard['details']['hijri_due_date']],
                    ] as $field)
                        <label class="block">
                            <span class="portal-label">{{ $field['label'] }}</span>
                            <input name="{{ $field['name'] }}" value="{{ old($field['name'], $field['value']) }}" class="portal-field">
                        </label>
                    @endforeach
                    <label class="block lg:col-span-2">
                        <span class="portal-label">{{ __('ui.reason') }}</span>
                        <input name="reason" value="{{ old('reason', $wizard['details']['reason']) }}" placeholder="{{ __('ui.reason') }}" class="portal-field">
                    </label>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 p-5">
                <a href="{{ route('bonds.create.type') }}" class="portal-btn-secondary">{{ __('ui.previous') }}</a>
                <button class="portal-btn-primary">{{ __('ui.next') }}</button>
            </div>
        </form>
    </section>
@endsection
