@extends('layouts.app')

@section('title', 'Ikaslea · Fitxa')

@section('content')
    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif
    <h1>{{ $teacher->name }}</h1>
    <p>Helbide elektronikoa: {{ $teacher->email }}</p>
    
    <a href="{{ route('teachers.delete', $teacher) }}">Ezabatu</a>
    <a href="{{ route('teachers.edit', $teacher) }}">Editatu</a>
    <a href="{{ route('teachers.index') }}">Itzuli zerrendara</a>
@endsection