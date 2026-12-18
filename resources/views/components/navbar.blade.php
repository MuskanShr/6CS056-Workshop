
<nav class="bg-gray-900 text-white px-4 py-4 sm:px-6">
    <div class="mx-auto flex flex-col items-center justify-between gap-4 md:flex-row">

        <a href="{{ route('courses.index') }}"
           class="text-xl font-bold text-white hover:text-blue-300">
            Training Institute
        </a>

        @guest
            <div class="flex flex-col items-center gap-4 sm:flex-row">
                <a href="{{ route('register') }}"
                   class="rounded px-3 py-2 text-gray-200 hover:bg-gray-700 hover:text-white">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="rounded px-3 py-2 text-gray-200 hover:bg-gray-700 hover:text-white">
                    Login
                </a>
            </div>
        @endguest

        @auth
            <div class="flex flex-col items-center gap-3 sm:flex-row">

                <a href="{{ route('courses.index') }}"
                   class="rounded px-3 py-2 text-gray-200 hover:bg-gray-700 hover:text-white {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : '' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="rounded px-3 py-2 text-gray-200 hover:bg-gray-700 hover:text-white {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : '' }}">
                    Students
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="rounded bg-red-600 px-4 py-2 text-white hover:bg-red-700">
                        Log Out
                    </button>
                </form>

            </div>
        @endauth

    </div>
</nav>
