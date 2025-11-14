@extends('layouts.app')

@section('title', 'Create User')

@section('content')
<h2 class="text-2xl font-bold mb-6">Create New User</h2>

{{-- ✅ Show validation errors --}}
@if ($errors->any())
    <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
        <ul class="list-disc ml-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('user_forms.store') }}" enctype="multipart/form-data" class="space-y-4 bg-white p-6 rounded shadow-md">
    @csrf

    <div>
        <label class="block mb-1 text-gray-700">Name</label>
        <input type="text" name="name" value="{{ old('name') }}"
               class="w-full border border-gray-400 hover:border-gray-500 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-lg p-1 transition" required>
    </div>

    <div>
        <label class="block mb-1 text-gray-700">Email</label>
        <input type="email" name="email" value="{{ old('email') }}"
               class="w-full border border-gray-400 hover:border-gray-500 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-lg p-1 transition" required>
    </div>

    {{-- ✅ Add missing password field --}}
    <div>
        <label class="block mb-1 text-gray-700">Password</label>
        <input type="password" name="password"
               class="w-full border border-gray-400 hover:border-gray-500 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-lg p-1 transition" required>
    </div>

    <div>
        <label class="block mb-1 text-gray-700">Confirm Password</label>
        <input type="password" name="password_confirmation"
               class="w-full border border-gray-400 hover:border-gray-500 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-lg p-1 transition" required>
    </div>

    <div>
        <label class="block mb-1 text-gray-700">Image</label>
        <input type="file" name="image"
               class="w-full border border-gray-400 hover:border-gray-500 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-lg p-1 transition">
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Submit</button>
</form>
@endsection
