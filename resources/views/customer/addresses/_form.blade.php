@csrf

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-charcoal mb-1.5">Label</label>
        <input type="text" name="label" value="{{ old('label', $address->label ?? 'Home') }}" placeholder="Home, Office, ..."
            class="input-field">
        @error('label')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-charcoal mb-1.5">Country</label>
        <input type="text" name="country" value="{{ old('country', $address->country ?? 'Nepal') }}" placeholder="Country"
            class="input-field">
        @error('country')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-charcoal mb-1.5">Address Line 1</label>
    <input type="text" name="address_line_1" value="{{ old('address_line_1', $address->address_line_1 ?? '') }}" placeholder="House no, Street, Tole/Area"
        class="input-field">
    @error('address_line_1')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-medium text-charcoal mb-1.5">Address Line 2 <span class="text-charcoal-light">(optional)</span></label>
    <input type="text" name="address_line_2" value="{{ old('address_line_2', $address->address_line_2 ?? '') }}" placeholder="Ward, Municipality, Landmark"
        class="input-field">
    @error('address_line_2')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div>
        <label class="block text-sm font-medium text-charcoal mb-1.5">City / Municipality</label>
        <input type="text" name="city" value="{{ old('city', $address->city ?? '') }}" placeholder="Butwal"
            class="input-field">
        @error('city')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-charcoal mb-1.5">Province / State</label>
        <input type="text" name="state" value="{{ old('state', $address->state ?? '') }}" placeholder="Lumbini"
            class="input-field">
        @error('state')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-charcoal mb-1.5">Postal Code</label>
        <input type="text" name="postal_code" value="{{ old('postal_code', $address->postal_code ?? '') }}" placeholder="32907"
            class="input-field">
        @error('postal_code')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
</div>

@if(settings('ncm_enabled') === '1')
<p class="text-xs text-charcoal-light mt-2">NCM delivery availability is determined automatically based on your city and address.</p>
@endif
