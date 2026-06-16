@extends('layouts.portal')

@section('title', __('ui.create_bond'))
@section('page_title', __('ui.create_bond'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.create_bond'))

@section('content')
    <section class="portal-page-stack">
        @include('portal.bonds.create.partials.steps', ['current' => 1])

        <div class="portal-surface overflow-hidden">
            <div class="portal-panel-heading">
                <div>
                    <p class="portal-section-kicker">{{ __('ui.create_bond') }}</p>
                    <h2 class="portal-section-title mt-1">{{ __('ui.bond_type') }}</h2>
                </div>
            </div>
            <div class="grid gap-4 p-5 lg:grid-cols-2">
                @foreach ([
                    ['title' => __('ui.individual'), 'value' => 'individual', 'description' => __('ui.single_bond_description'), 'tone' => 'bg-primary-50 text-primary-800 ring-primary-100', 'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 9a7 7 0 0 1 14 0'],
                    ['title' => __('ui.grouped'), 'value' => 'grouped', 'description' => __('ui.grouped_bond_description'), 'tone' => 'bg-emerald-50 text-emerald-800 ring-emerald-100', 'icon' => 'M7 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm10 0a4 4 0 1 0 0-8M3 21a7 7 0 0 1 8-6.9M13 21a7 7 0 0 1 8-6.9'],
                ] as $type)
                    <article class="rounded-lg border border-slate-200 bg-slate-50/70 p-6 transition hover:-translate-y-0.5 hover:border-primary-300 hover:bg-white hover:shadow-md">
                        <div class="flex items-start justify-between gap-4">
                            <span class="grid size-14 place-items-center rounded-lg ring-1 {{ $type['tone'] }}">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="{{ $type['icon'] }}" />
                                </svg>
                            </span>
                            <h3 class="text-2xl font-black text-slate-950">{{ $type['title'] }}</h3>
                        </div>
                        <p class="mt-8 min-h-28 text-sm font-semibold leading-7 text-slate-600">{{ $type['description'] }}</p>
                        <a href="{{ route('bonds.create.details', ['type' => $type['value']]) }}" class="portal-btn-primary mt-6 w-full">
                            {{ __('ui.choose') }}
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
