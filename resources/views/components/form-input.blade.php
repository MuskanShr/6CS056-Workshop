
@props(['name', 'label' => null, 'type' => 'text', 'value' => ''])

<div>
    @if ($label)
        <label for="{{ $name }}">{{ $label }}</label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ old($name, $value) }}"
    >

    @error($name)
        <p>{{ $message }}</p>
    @enderror
</div>
