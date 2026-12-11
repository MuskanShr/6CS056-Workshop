<nav class="navbar">
    @guest
        <div>
            <a href="{{ route('register') }}">Register</a>
            <a href="{{ route('login') }}">Login</a>
        </div>
    @endguest

    @auth
        <div>
            <a href="{{ route('courses.index') }}">Courses</a>
            <a href="{{ route('students.index') }}">Students</a>

            <form method="POST" action="{{ route('logout') }}"
                  class="inline-form">
                @csrf

                <button type="submit" class="btn">
                    Log Out
                </button>
            </form>
        </div>
    @endauth
</nav>
