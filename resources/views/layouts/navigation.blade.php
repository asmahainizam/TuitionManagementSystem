
<nav class="navbar">

    <div class="header-img">
        <img src="{{ asset('images/tuitionlogo.png') }}" alt="SmartTuition Logo">
    </div>

    <div class="navbar-menu">
        <a href="{{ url('/admin/dashboard') }}">Home</a>

        @guest
        @else
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        @endguest

        <a href="{{ url('/contact') }}">Contact Us</a>
</div>
</nav>

