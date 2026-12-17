
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>@yield('title') | Training Institute</title>
</head>

<body class="min-h-screen bg-gray-50 text-gray-800 antialiased flex flex-col">

    @include('partials.navbar')

    <main class="w-full max-w-7xl mx-auto px-4 py-8 flex-1">

        <x-alert />

        @yield('content')

    </main>

    @include('partials.footer')

    @yield('scripts')

</body>

</html>
