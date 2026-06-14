<nav class="navbar">
    <div class="header-img">
        <img src="{{ asset('images/tuitionlogo.png') }}" alt="Logo">
    </div>

    <div class="navbar-menu">
        <a href="{{ url('student/dashboard') }}">Home</a>
    
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</nav>
