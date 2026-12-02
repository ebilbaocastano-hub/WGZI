@extends('layouts.app')

@section('title', 'Irakasle berria')

@section('content')

    <h1>Irakasle berria</h1>
    @if ($errors->any())
        <ul class="error" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form method="POST" action="{{ route('teachers.store') }}">
        @csrf
        @include('teachers._form')
        <button type="submit">Gorde</button>
    </form>

@endsection
