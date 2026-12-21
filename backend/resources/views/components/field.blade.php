@props(['name', 'label'])

<div class="field">
    <label for="{{ $name }}" class="field__label">{{ $label }}</label>
    {{ $slot }}
    @error($name)
        <span class="field__error">{{ $message }}</span>
    @enderror
</div>
