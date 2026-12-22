<nav class="bg-neutral-950 text-white shadow-sm">
    <div class="mx-auto flex w-full max-w-6xl flex-col items-center justify-between gap-4 px-4 py-4 sm:px-6 md:flex-row lg:px-8">
        <a href="/" class="text-xl font-bold tracking-tight text-white transition hover:text-orange-300">
            Training <span class="text-orange-500">Institute</span>
        </a>

        <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3">
            @guest
                <a
                    href="{{ route('register') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium transition hover:bg-neutral-800 hover:text-white',
                        'bg-neutral-800 text-white' => request()->routeIs('register'),
                        'text-slate-200' => ! request()->routeIs('register'),
                    ])
                >
                    Register
                </a>
                <a
                    href="{{ route('login') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium transition hover:bg-neutral-800 hover:text-white',
                        'bg-neutral-800 text-white' => request()->routeIs('login'),
                        'text-slate-200' => ! request()->routeIs('login'),
                    ])
                >
                    Login
                </a>
            @endguest

            @auth
                <a
                    href="{{ route('courses.index') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium transition hover:bg-neutral-800 hover:text-white',
                        'bg-neutral-800 text-white' => request()->routeIs('courses.*'),
                        'text-slate-200' => ! request()->routeIs('courses.*'),
                    ])
                >
                    Courses
                </a>
                <a
                    href="{{ route('students.index') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium transition hover:bg-neutral-800 hover:text-white',
                        'bg-neutral-800 text-white' => request()->routeIs('students.*'),
                        'text-slate-200' => ! request()->routeIs('students.*'),
                    ])
                >
                    Students
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-md border border-neutral-700 px-3 py-2 text-sm font-medium text-slate-100 transition hover:bg-neutral-800"
                    >
                        Log Out
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
