@extends('layouts.app')

@section('title', 'Modulu Berria')

@section('content')

    <h1>Modulu Berria</h1>
    @if ($errors->any())
        <ul class="error" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form method="POST" action="{{ route('modules.store') }}">
        @csrf
        @include('modules._form')
        <button type="submit">Gorde</button>
    </form>

@endsection
