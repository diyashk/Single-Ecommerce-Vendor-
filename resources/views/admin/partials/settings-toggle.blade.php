@php($toggleId = 'settings-toggle-' . preg_replace('/[^a-z0-9]+/i', '-', $name))
<div>
    <div class="flex items-start justify-between gap-4 py-4">
        <div class="pr-6">
            <label for="{{ $toggleId }}" class="block text-sm font-medium text-gray-800 dark:text-white/90">{{ $label }}</label>
            @if(! empty($help))
                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">{{ $help }}</p>
            @endif
            @if(! empty($noteOff) && ! $enabled)
                <p class="mt-1.5 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-medium text-amber-700 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-400">{{ $noteOff }}</p>
            @endif
        </div>
        <div class="flex shrink-0 items-center" x-data="{ toggle: {{ $enabled ? 'true' : 'false' }} }">
            <input type="hidden" name="{{ $name }}" value="0" />
            <input type="hidden" name="{{ $name }}" :value="toggle ? '1' : '0'" />
            <button
                type="button"
                id="{{ $toggleId }}"
                role="switch"
                class="ss-toggle relative inline-flex h-6 w-11 shrink-0 cursor-pointer items-center rounded-full transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/60"
                :aria-checked="toggle ? 'true' : 'false'"
                :data-on="toggle ? '1' : '0'"
                :class="toggle ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'"
                @click="toggle = !toggle"
            ></button>
        </div>
    </div>
    @error($errorKey)
        <p class="pb-2 text-xs text-error-500">{{ $message }}</p>
    @enderror
</div>