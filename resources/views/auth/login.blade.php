<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded-lg shadow-md w-96">
    <h2 class="text-3xl underline font-bold mb-6 text-center">Login</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 text-gray-700">Email</label>
            <input type="email" name="email" class="w-full border-gray-300 rounded-lg" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 text-gray-700">Password</label>
            <input type="password" name="password" class="w-full border-gray-300 rounded-lg" required>
        </div>

        <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Login</button>
    </form>

    <p class="mt-4 text-sm text-center">No account?
        <a href="{{ route('register') }}" class="text-blue-600 font-semibold">Register</a>
    </p>
</div>

</body>
</html>
