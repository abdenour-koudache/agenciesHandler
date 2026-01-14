<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Agency Management')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex space-x-4">
                    <a href="/" class="text-xl font-bold text-gray-800">Agency Management</a>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('agencies.index') }}" class="text-gray-600 hover:text-gray-900">Agencies</a>
                    <a href="{{ route('employees.index') }}" class="text-gray-600 hover:text-gray-900">Employees</a>
                    <a href="{{ route('recommendations.index') }}" class="text-gray-600 hover:text-gray-900">Recommendations</a>
                    <a href="{{ route('agencies.create') }}" class="text-gray-600 hover:text-gray-900">Create Agency</a>
                    <div name="content">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                                        this.closest('form').submit();">
                                <img src="{{ asset('icons/logout.png') }}" alt="Delete" class="icon" style=" width: 30px; height: 30px; cursor: pointer;">
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" id="message">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" id="message">
                {{ session('error') }}
            </div>
        @endif
        @if(session('error') or session('success'))
            <script>
                setTimeout(() => {
                    const div = document.getElementById('message');
                    if (div) {
                        div.style.display = 'none';
                    }
                }, 5000);
            </script>
        @endif
        @yield('content')
    </main>
</body>
</html>