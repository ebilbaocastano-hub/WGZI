@extends('layouts.app')

@section('title', 'Ikasle berria')

@section('content')

    <h1>Ikasle berria</h1>
    @if ($errors->any())
        <ul class="error" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form method="POST" action="{{ route('students.store') }}">
        @csrf
        @include('students._form')
        <button type="submit">Gorde</button>
    </form>

@endsection
