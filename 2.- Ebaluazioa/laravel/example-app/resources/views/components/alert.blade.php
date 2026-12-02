{{-- <div class="alerta" role="alert">

    <strong>Alerta!</strong> Kontuz!

    {{$slot}}
    

</div> --}}

{{-- <div class="alerta" role="alert">

    <strong>{{ $title ?? 'Alerta!' }}</strong>

    {{ $slot }}
</div> --}}

@props(['type' => 'info'])

@php
    $klasea = match ($type) {
        'danger' => 'alerta-danger',
        'success' => 'alerta-success',
        default => 'alerta-info',
    };
@endphp

<div {{ $attributes->class(['alerta', $klasea]) }} role="alert">
    <strong>{{ $title ?? 'Alerta!' }}</strong>
    {{ $slot }}
</div>