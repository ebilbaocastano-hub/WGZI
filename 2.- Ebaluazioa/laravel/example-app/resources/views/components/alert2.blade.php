<div {{ $attributes->class(['alerta', $klasea]) }} role="alert">
    <strong>{{ $title ?? 'Alerta!' }}</strong>
    {{ $slot }}
</div>