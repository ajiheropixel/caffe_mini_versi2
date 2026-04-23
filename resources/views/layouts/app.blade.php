<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CaffeMini - @yield('title', 'Kafe Modern')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-cream {
            background-color: #fdf8f0;
        }

        .bg-coffee {
            background-color: #6F4E37;
        }

        .text-coffee {
            color: #6F4E37;
        }

        .border-coffee {
            border-color: #6F4E37;
        }

        .hover-bg-coffee:hover {
            background-color: #6F4E37;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #fdf8f0;
        }

        ::-webkit-scrollbar-thumb {
            background: #6F4E37;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #8B5E3C;
        }
    </style>
    @stack('styles')
</head>

<body class="bg-cream">
    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @stack('scripts')
</body>

</html>
