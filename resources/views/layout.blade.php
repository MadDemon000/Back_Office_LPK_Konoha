<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', '')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="shortcut icon" href="{{ asset('assets/img/logo2.png') }}" type="image/x-icon">
</head>

<body class="bg-slate-100 text-slate-800 antialiased">
    <x-sidenavbar></x-sidenavbar>

    <!-- Area Konten + Footer berada tepat di sebelah kanan sidebar (sm:ml-64) dan di bawah navbar (pt-16 / pt-[68px]) -->
    <div class="sm:ml-64 flex flex-col min-h-screen pt-16">
        <main class="flex-1 w-full max-w-full p-4 sm:p-6">
            @yield('content')
        </main>

        <x-footer></x-footer>
    </div>

    @stack('script')
    @include('sweetalert::alert')
</body>

</html>
