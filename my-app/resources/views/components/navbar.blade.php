
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="/">
            Training Institute
        </a>

        <div class="navbar-nav ms-auto">

            @guest

                <a class="nav-link" href="{{ route('register') }}">
                    Register
                </a>

                <a class="nav-link" href="{{ route('login') }}">
                    Login
                </a>

            @endguest

            @auth

                <span class="nav-link fw-bold" style="color: white !important;">
                       Hi, {{ Auth::user()->name }}
                </span>

                <a class="nav-link" href="{{ route('courses.index') }}">
                    Courses
                </a>

                <a class="nav-link" href="{{ route('students.index') }}">
                    Students
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-danger ms-2">
                        Log Out
                    </button>
                </form>

            @endauth

        </div>
    </div>
</nav>
