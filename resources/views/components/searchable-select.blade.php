@props(['name', 'label', 'options' => [], 'placeholder' => null, 'required' => false, 'selected' => ''])

<div class="searchable-select-wrapper" data-selected="{{ $selected }}">
    <label class="form-label">{{ $label }}</label>
    <div class="relative mt-1">
        <input type="hidden" name="{{ $name }}" class="searchable-select-value">
        <input type="text"
               class="searchable-select-input form-input pr-8"
               placeholder="{{ $placeholder ?? __('messages.search') }}"
               autocomplete="off"
               data-options='{{ json_encode($options) }}'
               {{ $required ? 'required' : '' }}>
        <svg class="absolute right-2 top-1/2 -translate-y-1/2 w-4 h-4 text-navy-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        <div class="searchable-select-dropdown absolute z-50 mt-1 w-full bg-white dark:bg-navy-700 border border-gray-200 dark:border-navy-500 rounded-xl shadow-lg max-h-48 overflow-y-auto hidden"></div>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.searchable-select-wrapper').forEach(function(wrapper) {
    var input = wrapper.querySelector('.searchable-select-input');
    var hidden = wrapper.querySelector('.searchable-select-value');
    var dropdown = wrapper.querySelector('.searchable-select-dropdown');

    function getOptions() {
        try { return JSON.parse(input.dataset.options); } catch(e) { return {}; }
    }

    function render(filter) {
        var options = getOptions();
        dropdown.innerHTML = '';
        var hasResults = false;
        Object.keys(options).forEach(function(val) {
            var label = options[val];
            if (!filter || label.toLowerCase().includes(filter.toLowerCase())) {
                hasResults = true;
                var div = document.createElement('div');
                div.className = 'px-4 py-2 text-sm cursor-pointer hover:bg-brand-50 dark:hover:bg-navy-600 dark:text-gray-200' + (hidden.value === val ? ' bg-brand-50 dark:bg-navy-600' : '');
                div.textContent = label;
                div.dataset.value = val;
                div.addEventListener('click', function() {
                    hidden.value = val;
                    input.value = label;
                    dropdown.classList.add('hidden');
                });
                dropdown.appendChild(div);
            }
        });
        if (!hasResults) {
            var div = document.createElement('div');
            div.className = 'px-4 py-2 text-sm text-navy-400 dark:text-gray-500';
            div.textContent = '{{ __('messages.no_results_found') }}';
            dropdown.appendChild(div);
        }
    }

    input.addEventListener('focus', function() {
        render(input.value);
        dropdown.classList.remove('hidden');
    });
    input.addEventListener('input', function() {
        render(input.value);
        dropdown.classList.remove('hidden');
    });
    document.addEventListener('click', function(e) {
        if (!wrapper.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });
    input.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') dropdown.classList.add('hidden');
        if (e.key === 'Enter') { e.preventDefault(); var items = dropdown.querySelectorAll('[data-value]'); if (items.length === 1) items[0].click(); }
    });
});
</script>
@endpush
