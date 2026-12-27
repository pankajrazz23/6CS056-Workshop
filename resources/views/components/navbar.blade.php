<nav class="bg-slate-950 text-white shadow-sm">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a class="text-lg font-bold tracking-tight text-white transition hover:text-indigo-200" href="{{ auth()->check() ? route('courses.index') : url('/') }}">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-2">
            @auth
                <a
                    class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-white/10 hover:text-white {{ request()->routeIs('courses.*') ? 'bg-white/10 text-white' : 'text-slate-300' }}"
                    href="{{ route('courses.index') }}"
                    @if(request()->routeIs('courses.*')) aria-current="page" @endif
                >Courses</a>
                <a
                    class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-white/10 hover:text-white {{ request()->routeIs('students.*') ? 'bg-white/10 text-white' : 'text-slate-300' }}"
                    href="{{ route('students.index') }}"
                    @if(request()->routeIs('students.*')) aria-current="page" @endif
                >Students</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="rounded-md px-3 py-2 text-sm font-medium text-slate-300 transition hover:bg-white/10 hover:text-white" type="submit">
                        Log Out
                    </button>
                </form>
            @else
                <a
                    class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-white/10 hover:text-white {{ request()->routeIs('register') ? 'bg-white/10 text-white' : 'text-slate-300' }}"
                    href="{{ route('register') }}"
                >Register</a>
                <a
                    class="rounded-md bg-indigo-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-400"
                    href="{{ route('login') }}"
                >Log In</a>
            @endauth
        </div>
    </div>
</nav>
