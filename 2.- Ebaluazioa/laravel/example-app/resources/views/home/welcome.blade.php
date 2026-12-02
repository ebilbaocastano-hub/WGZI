    @extends('layouts.app')

    @section('title', 'Welcome')

    @section('content')

        <p>Welcome bistatik {{ $name }}!</p>
        @if ($name === 'eder')
            <p>Kaixo, eder zara!</p>
        @endif

    @endsection
