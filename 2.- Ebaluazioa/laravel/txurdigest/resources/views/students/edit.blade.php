@extends('layouts.app')

@section('title', 'Ikaslea editatu')

@section('content')
    <h1>Ikaslea editatu</h1>
    <form method="POST" action="{{ route('students.update', $student) }}">
        @csrf
        @method('PUT')
        @include('students._form')
        <button type="submit">Gorde</button>
    </form>
@endsection