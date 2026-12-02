@extends('layouts.app')

@section('title', 'Ikasleak')

@section('content')
    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif
    <h1>Ikasleak</h1>
    <a href="{{ route('students.create') }}">Ikasle berria</a>
    <ul>
        @forelse ($students as $student)
            <li>
                <a href="{{ route('students.show', $student) }}">{{ $student->name }}</a>
                · {{ $student->city }}
            </li>
        @empty
            <li>Ez dago erregistrorik.</li>
        @endforelse
    </ul>
    <div class="students-pagination">
        {{ $students->links() }}
    </div>
@endsection
