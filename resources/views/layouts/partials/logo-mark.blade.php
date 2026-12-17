{{--
    Brand mark — geometric single-storey "a" (same geometry as public/favicon.svg).
    @param string $tone   'ink' (dark tile, white glyph) or 'paper' (white tile, dark glyph)
    @param string $class  size utilities, e.g. 'size-8'
--}}
@php
    $isPaper = ($tone ?? 'ink') === 'paper';
    $tileColor = $isPaper ? '#ffffff' : '#0e1015';
    $glyphColor = $isPaper ? '#0e1015' : '#ffffff';
@endphp
<svg viewBox="0 0 64 64" class="{{ $class ?? 'size-8' }} shrink-0" aria-hidden="true" focusable="false">
    <rect width="64" height="64" rx="14" fill="{{ $tileColor }}"/>
    <circle cx="29.5" cy="32" r="12.25" fill="none" stroke="{{ $glyphColor }}" stroke-width="9.5"/>
    <rect x="42" y="15" width="9.5" height="34" fill="{{ $glyphColor }}"/>
</svg>
