@extends('layouts.app')

@section('title', 'Hasiera')

@section('content')
    <h1>Ongi etorri nire webgunera!</h1>
    <p>Hau da hasierako orria.</p>

    @if (count($users) === 1)
        Erabiltzaile bakarra dago!
    @elseif (count($users) > 1)
        Erabiltzaile bat baino gehiago dago!
    @endif

    @unless (count($users) > 0)
        Ez dago erabiltzailerik.
    @endunless

    <ul>
        @foreach ($users as $user_name => $user_id)
            <li>{{ $user_name }}</li>
            <li>Erabiltzailearen ID-a: {{ $user_id }}</li>
        @endforeach
    </ul>

    {{-- Para llamar a una alerta predefinida
    <x-alert/> --}}
    {{--  Para llamar a una alerta personalizada. Parametros.

    <x-alert>
        Kontuz! Hau alerta pertsonalizatua da.
    </x-alert> --}}

    {{-- <x-alert>
        <x-slot:title>
            Datuak gordetzeko arazoa
        </x-slot:title>

        Egiaztatu sartutako datuak.
    </x-alert> --}}

    {{-- Konponente anonimo --}}
    <x-alert type="danger">
        <x-slot:title>
            Datuak gordetzeko arazoa
        </x-slot:title>

        Egiaztatu sartutako datuak.
    </x-alert> 

    <x-alert2 type="success">
    Datuak ondo gorde dira.
    </x-alert2>

@endsection
