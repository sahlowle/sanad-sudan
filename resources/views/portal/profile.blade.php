@extends('layouts.portal')

@section('title', __('ui.profile'))
@section('page_title', __('ui.profile'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.profile'))

@section('content')
    <section class="portal-surface mx-auto max-w-4xl p-6">
        <div class="grid gap-8 lg:grid-cols-[240px_1fr]">
            <aside class="text-center">
                <div class="mx-auto grid size-36 place-items-center rounded-full bg-primary-50 ring-8 ring-slate-50">
                    <span class="text-6xl font-black text-primary-700">س</span>
                </div>
                <h2 class="mt-4 text-2xl font-black text-slate-900">{{ $user->name }}</h2>
                <p class="mt-2 text-sm font-semibold text-slate-500">{{ $user->address }}</p>
                <p class="mt-4 rounded-lg border border-primary-100 bg-primary-50 px-3 py-2 text-sm font-bold text-primary-800">{{ __('ui.profile_note') }}</p>
            </aside>

            <form method="POST" action="{{ route('profile.update') }}" class="grid gap-4">
                @csrf
                @method('PUT')

                @foreach ([
                    ['label' => __('ui.user_name'), 'name' => 'name', 'value' => old('name', $user->name)],
                    ['label' => __('ui.national_id'), 'name' => 'national_id', 'value' => old('national_id', $user->national_id)],
                    ['label' => __('ui.mobile'), 'name' => 'phone', 'value' => old('phone', $user->phone)],
                    ['label' => __('ui.email'), 'name' => 'email', 'value' => old('email', $user->email)],
                    ['label' => __('ui.address'), 'name' => 'address', 'value' => old('address', $user->address)],
                ] as $field)
                    <label class="block">
                        <span class="portal-label">{{ $field['label'] }}</span>
                        <input name="{{ $field['name'] }}" value="{{ $field['value'] }}" class="portal-field">
                    </label>
                @endforeach

                <div class="mt-2 flex flex-wrap gap-3">
                    <button class="portal-btn-primary">{{ __('ui.save') }}</button>
                    <a href="{{ route('dashboard') }}" class="portal-btn-danger">{{ __('ui.cancel') }}</a>
                </div>
            </form>
        </div>
    </section>
@endsection
