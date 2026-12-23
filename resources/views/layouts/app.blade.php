
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Training Institute Management')</title>

    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-gray-50 text-gray-900">

@auth
<div class="flex min-h-screen flex-col md:flex-row">

    <aside class="w-full shrink-0 bg-gray-900 p-4 text-white md:min-h-screen md:w-64 md:p-6">

        <div class="mb-8 text-2xl font-bold tracking-tight">
            Training<span class="text-blue-400">Hub.</span>
        </div>

        <div class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-400">Main menu</div>

        <a href="{{ route('students.index') }}"
           class="mb-1 block rounded-md px-3 py-2 transition hover:bg-gray-800 {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
            Students
        </a>

        <a href="{{ route('courses.index') }}"
           class="mb-1 block rounded-md px-3 py-2 transition hover:bg-gray-800 {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
            Courses
        </a>

        @if(auth()->user()->role === 'admin')
            <div class="mb-2 mt-6 text-xs font-semibold uppercase tracking-wider text-gray-400">Administration</div>
            <a class="mb-1 block rounded-md px-3 py-2 text-gray-300 transition hover:bg-gray-800" href="{{ route('students.index') }}">Student Management</a>
            <a class="mb-1 block rounded-md px-3 py-2 text-gray-300 transition hover:bg-gray-800" href="{{ route('courses.index') }}">Course Management</a>
        @endif

        <div class="mb-2 mt-6 text-xs font-semibold uppercase tracking-wider text-gray-400">Account</div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="mt-2 w-full rounded-md bg-red-600 px-3 py-2 font-medium text-white transition hover:bg-red-700">
                Logout
            </button>
        </form>

    </aside>

    <div class="flex min-w-0 flex-1 flex-col">

        <header class="flex flex-col gap-2 border-b border-gray-200 bg-white px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div class="text-xl font-semibold text-gray-900">
                @yield('heading', 'Dashboard')
            </div>

            <div class="text-sm text-gray-600">
                {{ auth()->user()->name }}
                ({{ ucfirst(auth()->user()->role) }})
            </div>
        </header>

        <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</div>

@else

    <main class="flex min-h-screen items-center justify-center px-4 py-8">
        <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            @yield('content')
        </div>
    </main>

@endauth

<footer class="border-t border-gray-200 bg-white px-4 py-4 text-center text-sm text-gray-500">
    &copy; {{ date('Y') }} TrainingHub. All rights reserved.
</footer>

</body>
</html>
