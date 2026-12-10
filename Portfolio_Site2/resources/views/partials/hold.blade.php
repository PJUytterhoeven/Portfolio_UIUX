{{-- Eén greep. $shape kiest de vorm, $color de kleur van het project. --}}
@php
    $shapes = [
        'M40 6 C62 4 78 20 76 40 C74 62 56 78 36 74 C16 70 4 54 8 34 C11 18 22 7 40 6 Z',
        'M14 18 C30 2 70 0 82 22 C92 40 70 52 48 54 C26 56 2 46 4 32 C5 26 9 22 14 18 Z',
        'M44 4 C60 10 74 30 70 52 C66 72 44 80 28 70 C12 60 8 38 18 22 C24 12 32 2 44 4 Z',
        'M8 40 C6 22 22 6 44 8 C64 10 80 26 74 44 C68 58 60 50 44 56 C28 62 10 58 8 40 Z',
    ];
@endphp
<svg class="hold {{ $class ?? '' }}" viewBox="0 0 86 82" aria-hidden="true" focusable="false">
    <path d="{{ $shapes[$shape % 4] }}" style="fill: var(--c{{ $color }})"/>
    <circle cx="42" cy="38" r="5" class="bolt"/>
</svg>
