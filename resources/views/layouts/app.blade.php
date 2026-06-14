<!DOCTYPE html>
<html lang="en">
<head>
    <title>SmartStudent Tuition</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @auth
        @if (Auth::user()->role === 'admin')
            @include('layouts.admin_nav')
        @elseif (Auth::user()->role === 'tutor')
            @include('layouts.tutor_nav')
        @elseif (Auth::user()->role === 'student')
            @include('layouts.student_nav')
        @endif
    @endauth

    {{-- Content --}}
    <div class="container">
        @yield('content')
    </div>

    @include('layouts.footer')

</body>
</html>

