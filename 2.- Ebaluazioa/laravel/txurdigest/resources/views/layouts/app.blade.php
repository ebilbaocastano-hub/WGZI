<!doctype html>
<html lang="eu">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TxurdiGest') · TxurdiGest</title>
    {{-- <link rel="stylesheet" href="{{ asset('css/style.css') }}"> --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header>
        <nav aria-label="Nabigazio nagusia">
            <a href="{{ route('home') }}">TxurdiGest</a>
            <a href="{{ route('students.index') }}">Ikasleak</a>
            <a href="{{ route('teachers.index') }}">Irakasleak</a>
            <a href="{{ route('modules.index') }}">Moduluak</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>FP Txurdinaga</footer>
</body>
</html>