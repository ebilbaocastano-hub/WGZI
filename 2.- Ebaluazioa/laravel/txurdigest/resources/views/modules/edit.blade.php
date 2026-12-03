@extends('layouts.app')

@section('title', 'Modulua editatu')

@section('content')
    <h1>Modulua editatu</h1>

    @if ($errors->any())
            <ul class="errors" role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
    @endif

    <form action="{{route('modules.update', $module)}}">
        @csrf
        @method('PUT')
        @include('modules._form')
        <button type="submit">Gorde</button>
        <a href="{{ route('modules.index') }}">Utzi</a>
    </form>

@endsection
