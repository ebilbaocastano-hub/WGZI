@extends('layouts.app')

@section('title', 'Irakasleak')

@section('content')

    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif
    <h1>Irakasleak</h1>
    <a href="{{ route('teachers.create') }}">Irakasle berria</a>
    <ul>
        @forelse ($teachers as $teacher)
            <li>
                <a href="{{ route('teachers.show', $teacher) }}">{{ $teacher->name }}</a>
            </li>
        @empty
            <li>Ez dago erregistrorik.</li>
        @endforelse
    </ul>
    <div class="teachers-pagination">
        {{ $teachers->links() }}
    </div>

@endsection
