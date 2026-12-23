<nav class="bg-gray-900 text-white shadow-sm">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="text-center text-lg font-bold tracking-tight text-white md:text-left">
            {{ config('app.name', 'Training Institute') }}
        </a>

        <div class="flex flex-col items-stretch gap-2 md:flex-row md:flex-wrap md:items-center">
            @auth
                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-md px-3 py-2 text-center text-sm font-medium transition md:text-left {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}"
                >
                    Courses
                </a>

                <a
                    href="{{ route('students.index') }}"
                    class="rounded-md px-3 py-2 text-center text-sm font-medium transition md:text-left {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}"
                >
                    Students
                </a>

                <form method="POST" action="{{ route('logout') }}" class="w-full md:w-auto">
                    @csrf
                    <button
                        type="submit"
                        class="w-full cursor-pointer rounded-md px-3 py-2 text-center text-sm font-medium text-gray-200 transition hover:bg-gray-800 hover:text-white md:w-auto md:text-left"
                    >
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a
                    href="{{ route('login') }}"
                    class="rounded-md px-3 py-2 text-center text-sm font-medium transition md:text-left {{ request()->routeIs('login') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}"
                >
                    Login
                </a>

                <a
                    href="{{ route('register') }}"
                    class="rounded-md px-3 py-2 text-center text-sm font-medium transition md:text-left {{ request()->routeIs('register') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}"
                >
                    Register
                </a>
            @endguest
        </div>
    </div>
</nav>