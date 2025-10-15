<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CineHub')</title>


    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">


@include('components.header')


@include('components.nav')


<main class="container mx-auto my-8 p-4 bg-white rounded shadow flex-grow">
    @yield('content')
</main>


@include('components.footer')

</body>
</html>
