@extends('layouts.portal')

@section('title', __('ui.create_bond'))
@section('page_title', __('ui.create_bond'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.create_bond'))

@section('content')
    <section class="mx-auto max-w-6xl">
        @include('portal.bonds.create.partials.steps', ['current' => 1])

        <div class="portal-surface p-5">
            <div>
                <p class="portal-section-kicker">{{ __('ui.create_bond') }}</p>
                <h2 class="portal-section-title">{{ __('ui.bond_type') }}</h2>
            </div>
            <div class="mt-5 grid gap-4 lg:grid-cols-2">
                @foreach ([
                    ['title' => __('ui.individual'), 'value' => 'individual', 'description' => __('ui.single_bond_description'), 'tone' => 'bg-primary-50 text-primary-800 ring-primary-100', 'marker' => 'I'],
                    ['title' => __('ui.grouped'), 'value' => 'grouped', 'description' => __('ui.grouped_bond_description'), 'tone' => 'bg-emerald-50 text-emerald-800 ring-emerald-100', 'marker' => 'G'],
                ] as $type)
                    <article class="rounded-lg border border-slate-200 bg-slate-50/50 p-6 transition hover:border-primary-300 hover:bg-white hover:shadow-md">
                        <div class="flex items-start justify-between gap-4">
                            <span class="grid size-14 place-items-center rounded-full text-lg font-black ring-1 {{ $type['tone'] }}">{{ $type['marker'] }}</span>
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
