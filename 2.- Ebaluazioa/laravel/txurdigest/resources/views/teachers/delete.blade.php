@extends('layouts.app')

@section('title', 'Ezabatu')

@section('content')
    <h1>Ezabatu</h1>
    <p>{{ $teacher->name }} ezabatu nahi duzu?</p>
    <form method="POST" action="{{ route('teachers.destroy', $teacher) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Bai, ezabatu</button>
        <a href="{{ route('teachers.show', $teacher) }}">Utzi</a>
    </form>
@endsection