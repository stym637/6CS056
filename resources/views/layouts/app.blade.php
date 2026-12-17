
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Training Institute Management')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

@auth
<div class="dashboard">

    <aside class="sidebar">

        <div class="brand">
            Training<span>Hub.</span>
        </div>

        <div class="sidebar-label">MAIN MENU</div>

        <a href="{{ route('students.index') }}"
           class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
            Students
        </a>

        <a href="{{ route('courses.index') }}"
           class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
            Courses
        </a>

        @if(auth()->user()->role === 'admin')
            <div class="sidebar-label">ADMINISTRATION</div>
            <a href="{{ route('students.index') }}">Student Management</a>
            <a href="{{ route('courses.index') }}">Course Management</a>
        @endif

        <div class="sidebar-label">ACCOUNT</div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger"
                    style="width:100%; margin-top:10px;">
                Logout
            </button>
        </form>

    </aside>

    <div class="main-area">

        <header class="topbar">
            <div class="topbar-title">
                @yield('heading', 'Dashboard')
            </div>

            <div class="user-info">
                {{ auth()->user()->name }}
                ({{ ucfirst(auth()->user()->role) }})
            </div>
        </header>

        <main class="content">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</div>

@else

    <main class="auth-container">
        <div class="auth-card">
            @yield('content')
        </div>
    </main>

@endauth

</body>
</html>
