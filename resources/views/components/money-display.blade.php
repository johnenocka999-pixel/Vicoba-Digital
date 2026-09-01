@props([
    'amount' => 0,
    'positive' => null,
    'currency' => 'TZS',
])

@php
    $formatted = number_format((float) $amount, 0, '.', ',');
    $isPositive = $positive ?? ($amount >= 0);
@endphp

<span class="{{ $isPositive ? 'money-positive' : 'money-negative' }}">
    {{ $currency }} {{ $formatted }}
</span>
