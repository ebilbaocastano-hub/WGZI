@extends('layouts.app')

@section('title', 'Ikaslea · Fitxa')

@section('content')
    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif
    <h1>{{ $student->name }}</h1>
    <p>Helbide elektronikoa: {{ $student->email }}</p>
    <p>Jaiotze-data: {{ $student->birth_date }}</p>
    <p>Udalerria: {{ $student->city }}</p>
    
    <a href="{{ route('students.delete', $student) }}">Ezabatu</a>
    <a href="{{ route('students.edit', $student) }}">Editatu</a>
    <a href="{{ route('students.index') }}">Itzuli zerrendara</a>
@endsection