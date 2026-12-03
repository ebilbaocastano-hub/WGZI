@extends('layouts.app')

@section('title', 'Modulua · Fitxa')

@section('content')
    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif
    <h1>{{ $module->name }}</h1>
    <p>Kodea: {{ $module->code }}</p>
    <p>Irakaslea: {{ $module->teacher->name }}</p>

    <a href="{{ route('modules.delete', $module) }}">Ezabatu</a>
    <a href="{{ route('modules.edit', $module) }}">Editatu</a>
    <a href="{{ route('modules.index') }}">Itzuli zerrendara</a>
@endsection
