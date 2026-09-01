@props([
    'name' => '',
    'label' => '',
    'required' => false,
    'disabled' => false,
    'error' => null,
    'placeholder' => 'Select an option',
    'options' => [],
    'selected' => '',
])

<div>
    @if($label)
        <label for="{{ $name }}" class="form-label">
            {{ $label }}
            @if($required)
                <span class="text-danger-500">*</span>
            @endif
        </label>
    @endif
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        class="form-select {{ $error ? 'form-input-error' : '' }}"
    >
        <option value="">{{ $placeholder }}</option>
        @foreach($options as $value => $label)
            <option value="{{ $value }}" {{ (old($name, $selected) == $value) ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    @if($error)
        <p class="form-error">{{ $error }}</p>
    @endif
</div>
