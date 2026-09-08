<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'PJBL-Ethnomedicine' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link
        href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
        rel="stylesheet"
    >
</head>



<body class="min-h-screen bg-white text-gray-800 antialiased flex flex-col">

    @include('components.navbar')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('components.footer')

</body>
</html>