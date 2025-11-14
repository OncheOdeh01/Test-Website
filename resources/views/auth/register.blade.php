<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded-lg shadow-md w-96">
    <h2 class="text-2xl font-bold mb-6 text-center">Register</h2>

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 text-gray-700">Name</label>
            <input type="text" name="name" class="w-full border-gray-300 rounded-lg" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 text-gray-700">Email</label>
            <input type="email" name="email" class="w-full border-gray-300 rounded-lg" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 text-gray-700">Password</label>
            <input type="password" name="password" class="w-full border-gray-300 rounded-lg" required>
        </div>

        <div class="mb-6">
            <label class="block mb-1 text-gray-700">Confirm Password</label>
            <input type="password" name="password_confirmation" class="w-full border-gray-300 rounded-lg" required>
        </div>

        <button class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">Register</button>
    </form>

    <p class="mt-4 text-sm text-center">Already have an account?
        <a href="{{ route('login') }}" class="text-blue-600 font-semibold">Login</a>
    </p>
</div>

</body>
</html>
