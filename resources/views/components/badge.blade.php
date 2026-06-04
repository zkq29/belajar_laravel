@props([
    'color' => 'primary'
])

<span {{ $attributes->merge(['class' => 'badge text-bg-' . $color]) }}>
    {{ $slot }}
</span>
