@props([
    'breadcrumb' => []
])

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Admin</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @stack("css")

    <!-- FONT AWESOME -->
    <script src="https://kit.fontawesome.com/531df77125.js" crossorigin="anonymous"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles

</head>
<body x-data="{ open: false }" :class="{ 'overflow-hidden': open }" class="sm:overflow-auto">
    @include('layouts.includes.admin.navigation')

    @include('layouts.includes.admin.sidebar')

    <div class="p-4 sm:ml-64">
        <div class="mt-14">
            <div class="flex items-center">
                @include('layouts.includes.admin.breadcrumb')
                @isset($action)
                    <div class="ml-auto">
                        {{ $action }}
                    </div>
                @endisset
            </div>

            <div class="p-4 border-2 border-gray-100 border-dashed rounded-lg dark:border-gray-700">
                {{ $slot }}
            </div>
        </div>

    </div>

    <div x-cloak x-show="open" class="bg-gray-900 bg-opacity-50 fixed inset-0 z-30 sm:hidden" x-on:click="open = false"></div>

    @stack('modals')

    @livewireScripts

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        Livewire.on('swal', data => {
            Swal.fire({
                title: data[0].title,
                text: data[0].text,
                icon: data[0].icon
            });
        });
    </script>

    @if (session("swal"))
        <script>
            Swal.fire({!! json_encode(session("swal")) !!});
        </script>
    @endif

    @stack("js")

</body>
</html>
