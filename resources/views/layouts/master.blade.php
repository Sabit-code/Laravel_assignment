<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
</head>
<body>

    {{-- Header --}}
    @include('partials.header')

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Main Content --}}
    @yield('content')

    {{-- Footer --}}
    @include('partials.footer')

</body>
</html>