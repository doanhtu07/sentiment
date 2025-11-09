@props(['name', 'disabled' => false])

<input name="{{ $name }}" {{ $disabled ? 'disabled' : '' }} {{ $attributes->class([
    'form-control',
    'is-invalid' => $errors->has($name)
]) }}>
