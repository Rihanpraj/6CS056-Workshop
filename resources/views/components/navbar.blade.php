<nav class="navbar">

    <a href="{{ url('/') }}">Training Institute</a>

    <div>
        @guest
            <a href="{{ route('register') }}">Register</a>
            <a href="{{ route('login') }}">Login</a>
        @endguest

        @auth
            <a href="{{ route('students.index') }}">Students</a>
            <a href="{{ route('courses.index') }}">Courses</a>

            <form action="{{ route('logout') }}"
                  method="POST" class="inline-form">
                @csrf

                <button type="submit" class="btn">
                    Logout
                </button>
            </form>
        @endauth
    </div>

</nav>