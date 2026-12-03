@extends('layouts.app')

@section('title', 'Moduluak')

@section('content')

    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif
    <h1>Moduluak</h1>
    <a href="{{ route('modules.create') }}">Modulu berria</a>
    <ul>
        @forelse ($modules as $module)
            <li>
                <a href="{{ route('modules.show', $module) }}">{{ $module->name }}</a>
            </li>
        @empty
            <li>Ez dago erregistrorik.</li>
        @endforelse
    </ul>
    <div class="modules-pagination">
        {{ $modules->links() }}
    </div>

@endsection
