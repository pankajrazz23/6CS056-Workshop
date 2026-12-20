
<nav style="padding: 15px; background: #eeeeee;">

    @guest
        <a href="{{ route('register') }}">Register</a>

        &nbsp; | &nbsp;

        <a href="{{ route('login') }}">Login</a>
    @endguest

    @auth
        <a href="{{ route('courses.index') }}">Courses</a>

        &nbsp; | &nbsp;

        <a href="{{ route('students.index') }}">Students</a>

        &nbsp; | &nbsp;

        <span>Welcome, {{ auth()->user()->name }}</span>

        &nbsp; | &nbsp;

        <form action="{{ route('logout') }}"
              method="POST"
              style="display: inline;">
            @csrf

            <button type="submit">Logout</button>
        </form>
    @endauth

</nav>
