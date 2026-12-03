@extends('layouts.app')

@section('title', 'Ezabatu')

@section('content')
    <h1>Ezabatu</h1>
    <p>{{ $module->name }} ezabatu nahi duzu?</p>
    <form method="POST" action="{{ route('modules.destroy', $module) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Bai, ezabatu</button>
        <a href="{{ route('modules.show', $module) }}">Utzi</a>
    </form>
@endsection
