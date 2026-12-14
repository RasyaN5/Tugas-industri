<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Data Siswa')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('siswa.partials.style')
</head>
<body class="sk">
    @yield('nav')
    @yield('content')
</body>
</html>
