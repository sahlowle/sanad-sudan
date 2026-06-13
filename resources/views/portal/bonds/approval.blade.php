@extends('layouts.portal')

@section('title', __('ui.bonds'))
@section('page_title', __('ui.bonds'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.bonds') . ' / ' . __('ui.bonds_approval'))

@section('content')
    <section class="mx-auto max-w-6xl">
        @include('portal.bonds.partials.tabs')
        @include('portal.bonds.partials.search')

        <div class="mt-6 overflow-x-auto rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
            <div class="grid min-w-[900px] grid-cols-[1.3fr_0.7fr_1fr_1fr_1fr_1fr_90px] gap-4 bg-slate-100 px-5 py-4 text-sm font-black text-slate-600">
                <span>{{ __('ui.issuer') }}</span>
                <span>{{ __('ui.type') }}</span>
                <span>{{ __('ui.bond_number') }}</span>
                <span>{{ __('ui.due_date') }}</span>
                <span>{{ __('ui.total') }}</span>
                <span>{{ __('ui.status') }}</span>
                <span></span>
            </div>
            <div class="grid min-w-[900px] grid-cols-[1.3fr_0.7fr_1fr_1fr_1fr_1fr_90px] gap-4 px-5 py-5 text-sm text-slate-500">
                <span class="col-span-7 text-center font-semibold text-slate-700">{{ __('ui.no_bonds') }}</span>
            </div>
        </div>
    </section>
@endsection
