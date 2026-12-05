
@props(['name', 'label' => null, 'value' => ''])

<div>
    @if ($label)
        <label for="{{ $name }}">{{ $label }}</label>
    @endif

    <textarea
        name="{{ $name }}"
        id="{{ $name }}"
        rows="4"
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p>{{ $message }}</p>
    @enderror
</div>
