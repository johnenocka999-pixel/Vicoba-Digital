@props([
    'name' => '',
    'type' => 'text',
    'label' => '',
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'error' => null,
    'helper' => null,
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

    @if($type === 'textarea')
        <textarea
            id="{{ $name }}"
            name="{{ $name }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            placeholder="{{ $placeholder }}"
            class="form-textarea {{ $error ? 'form-input-error' : '' }}"
        >{{ old($name, $value) }}</textarea>
    @elseif($type === 'select')
        <select
            id="{{ $name }}"
            name="{{ $name }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            class="form-select {{ $error ? 'form-input-error' : '' }}"
        >
            {{ $slot }}
        </select>
    @elseif($type === 'password')
        <div class="relative">
            <input
                type="password"
                id="{{ $name }}"
                name="{{ $name }}"
                value="{{ old($name, $value) }}"
                {{ $required ? 'required' : '' }}
                {{ $disabled ? 'disabled' : '' }}
                placeholder="{{ $placeholder }}"
                class="form-input pr-10 {{ $error ? 'form-input-error' : '' }}"
            />
            <button type="button" onclick="togglePasswordVisibility('{{ $name }}')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-primary-400 hover:text-primary-600">
                <svg id="{{ $name }}-eye" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </button>
        </div>
    @else
        <input
            type="{{ $type }}"
            id="{{ $name }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            placeholder="{{ $placeholder }}"
            class="form-input {{ $error ? 'form-input-error' : '' }}"
        />
    @endif

    @if($error)
        <p class="form-error">{{ $error }}</p>
    @else
        @error($name)
        <p class="form-error">{{ $message }}</p>
        @enderror
    @endif
    @if($helper && !$error && !$errors->has($name))
        <p class="text-xs text-primary-500 dark:text-gray-500 mt-1">{{ $helper }}</p>
    @endif
</div>
