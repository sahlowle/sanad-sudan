@extends('layouts.portal')

@section('title', __('ui.create_bond'))
@section('page_title', __('ui.create_bond'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.create_bond'))

@section('content')
    <section class="mx-auto max-w-6xl">
        @include('portal.bonds.create.partials.steps', ['current' => 1])

        <div class="rounded-lg bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-xl font-black text-primary-800">{{ __('ui.bond_type') }}</h2>
            <div class="mt-5 grid gap-4 lg:grid-cols-2">
                @foreach ([
                    ['title' => __('ui.individual'), 'description' => __('ui.single_bond_description'), 'route' => 'bonds.create.details', 'tone' => 'bg-primary-50 text-primary-800'],
                    ['title' => __('ui.grouped'), 'description' => __('ui.grouped_bond_description'), 'route' => 'bonds.create.details', 'tone' => 'bg-indigo-50 text-indigo-800'],
                ] as $type)
                    <article class="rounded-lg border border-slate-200 p-6 transition hover:border-primary-300 hover:shadow-md">
                        <div class="flex items-start justify-between gap-4">
                            <span class="grid size-14 place-items-center rounded-full {{ $type['tone'] }} text-2xl font-black">▤</span>
                            <h3 class="text-3xl font-black text-slate-950">{{ $type['title'] }}</h3>
                        </div>
                        <p class="mt-8 min-h-28 text-sm leading-7 text-slate-600">{{ $type['description'] }}</p>
                        <a href="{{ route($type['route']) }}" class="mt-6 flex w-full items-center justify-center rounded-md bg-primary-700 px-4 py-3 text-sm font-black text-white transition hover:bg-primary-800">
                            {{ __('ui.choose') }}
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
