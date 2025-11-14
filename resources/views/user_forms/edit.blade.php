@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Edit User</h2>
    <a href="{{ route('user_forms.index') }}"
       class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded transition">
        ← Back to List
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('user_forms.update', $userForm->id) }}" enctype="multipart/form-data"
      class="space-y-4 bg-white p-6 rounded shadow-md">
    @csrf
    @method('PUT')

    <div>
        <label class="block mb-1 text-gray-700">Name</label>
        <input type="text" name="name" value="{{ old('name', $userForm->name) }}"
               class="w-full border border-gray-400 rounded-lg p-2 focus:ring focus:ring-blue-200 focus:border-blue-500"
               required>
    </div>

    <div>
        <label class="block mb-1 text-gray-700">Email</label>
        <input type="email" name="email" value="{{ old('email', $userForm->email) }}"
               class="w-full border border-gray-400 rounded-lg p-2 focus:ring focus:ring-blue-200 focus:border-blue-500"
               required>
    </div>

    <div>
        <label class="block mb-1 text-gray-700">New Password (optional)</label>
        <input type="password" name="password"
               class="w-full border border-gray-400 rounded-lg p-2 focus:ring focus:ring-blue-200 focus:border-blue-500">
    </div>

    <div>
        <label class="block mb-1 text-gray-700">Confirm Password</label>
        <input type="password" name="password_confirmation"
               class="w-full border border-gray-400 rounded-lg p-2 focus:ring focus:ring-blue-200 focus:border-blue-500">
    </div>

    <div>
        <label class="block mb-1 text-gray-700">Profile Image</label>
        @if ($userForm->image)
            <img src="{{ asset('storage/' . $userForm->image) }}" class="w-24 h-24 object-cover rounded mb-2 border">
        @endif
        <input type="file" name="image"
               class="w-full border border-gray-400 rounded-lg p-2 focus:ring focus:ring-blue-200 focus:border-blue-500">
    </div>

    <div class="flex gap-3">
        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">
             Update
        </button>

        <a href="{{ route('user_forms.index') }}"
           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded transition">
             Cancel
        </a>
    </div>
</form>
@endsection

