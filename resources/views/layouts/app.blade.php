<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    @vite('resources/css/app.css')
    <script src="//unpkg.com/alpinejs" defer></script>
</head>

<body class="bg-gray-100 flex min-h-screen">
    <!-- 🌐 Sidebar -->
    <aside x-data="{ open: true }" class="bg-gray-900 text-white w-64 p-5 space-y-6 flex flex-col">
        <h2 class="text-2xl font-bold mb-6">User Dashboard</h2>

        <nav class="flex flex-col space-y-2">
            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md flex items-center gap-2 transition-all duration-200 ease-in-out
           {{ Route::is('dashboard') 
                ? 'bg-gray-700 shadow-lg shadow-gray-800/50 scale-[1.03]' 
                : 'hover:bg-gray-700 hover:shadow-md hover:scale-[1.02]' }}">
                 Dashboard
            </a>

            {{-- User List --}}
            <a href="{{ route('user_forms.index') }}" class="px-3 py-2 rounded-md flex items-center gap-2 transition-all duration-200 ease-in-out
           {{ Route::is('user_forms.index') 
                ? 'bg-gray-700 shadow-lg shadow-gray-800/50 scale-[1.03]' 
                : 'hover:bg-gray-700 hover:shadow-md hover:scale-[1.02]' }}">
                 User List
            </a>

            {{-- Create User --}}
            <a href="{{ route('user_forms.create') }}" class="px-3 py-2 rounded-md flex items-center gap-2 transition-all duration-200 ease-in-out
           {{ Route::is('user_forms.create') 
                ? 'bg-gray-700 shadow-lg shadow-gray-800/50 scale-[1.03]' 
                : 'hover:bg-gray-700 hover:shadow-md hover:scale-[1.02]' }}">
                 Create
            </a>

            {{-- Contacts --}}
            <a href="{{ route('contacts') }}" class="px-3 py-2 rounded-md flex items-center gap-2 transition-all duration-200 ease-in-out
           {{ Route::is('contacts') 
                ? 'bg-gray-700 shadow-lg shadow-gray-800/50 scale-[1.03]' 
                : 'hover:bg-gray-700 hover:shadow-md hover:scale-[1.02]' }}">
                 Contacts
            </a>

            {{-- Settings --}}
            <a href="{{ route('settings') }}" class="px-3 py-2 rounded-md flex items-center gap-2 transition-all duration-200 ease-in-out
           {{ Route::is('settings') 
                ? 'bg-gray-700 shadow-lg shadow-gray-800/50 scale-[1.03]' 
                : 'hover:bg-gray-700 hover:shadow-md hover:scale-[1.02]' }}">
                 Settings
            </a>
        </nav>

        {{-- Logout Button --}}
        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
            @csrf
            <button type="submit" class="w-full text-left px-3 py-2 rounded-md bg-red-600 hover:bg-red-700 font-semibold transition-all duration-200 ease-in-out hover:scale-[1.02] hover:shadow-md">
                 Logout
            </button>
        </form>
    </aside>

    <!-- 📄 Main -->
    <main class="flex-1 p-6">
        @yield('content')
    </main>
</body>
</html>
