<div class="portal-surface mt-6 grid gap-3 p-4 md:grid-cols-[190px_1fr_auto_auto] md:items-end">
    <label class="block">
        <span class="portal-label">{{ __('ui.search_by') }}</span>
        <select class="portal-field py-2.5">
            <option>{{ __('ui.bond_number') }}</option>
            <option>{{ __('ui.issuer') }}</option>
        </select>
    </label>
    <label class="block">
        <span class="portal-label">{{ __('ui.search') }}</span>
        <input class="portal-field py-2.5" placeholder="{{ __('ui.search_here') }}">
    </label>
    <button class="portal-btn-secondary py-2.5">{{ __('ui.search') }}</button>
    <button class="portal-btn-danger py-2.5">{{ __('ui.clear') }}</button>
</div>
