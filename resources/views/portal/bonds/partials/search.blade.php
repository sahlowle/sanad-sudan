<form method="GET" class="portal-surface mt-5 grid gap-3 p-4 md:grid-cols-[190px_1fr_auto_auto] md:items-end">
    <label class="block">
        <span class="portal-label">{{ __('ui.search_by') }}</span>
        <select name="search_by" class="portal-field py-2.5">
            <option value="bond_number" @selected(($searchBy ?? '') === 'bond_number')>{{ __('ui.bond_number') }}</option>
            <option value="issuer" @selected(($searchBy ?? '') === 'issuer')>{{ __('ui.issuer') }}</option>
        </select>
    </label>
    <label class="block">
        <span class="portal-label">{{ __('ui.search') }}</span>
        <input name="search" value="{{ $search ?? '' }}" class="portal-field py-2.5" placeholder="{{ __('ui.search_here') }}">
    </label>
    <button class="portal-btn-secondary py-2.5">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="m21 21-4.35-4.35M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z" />
        </svg>
        {{ __('ui.search') }}
    </button>
    <a href="{{ url()->current() }}" class="portal-btn-danger py-2.5">{{ __('ui.clear') }}</a>
</form>
