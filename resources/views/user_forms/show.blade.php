@extends('layouts.app')

@section('title', 'View User')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">User Profile</h2>
        <a href="{{ route('user_forms.index') }}" class="text-sm bg-gray-600 text-white px-3 py-1.5 rounded hover:bg-gray-700">
            ← Back to List
        </a>
    </div>

    <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
        {{-- User Image --}}
        <div class="shrink">
            @if($userForm->image)
                <img src="{{ asset('storage/' . $userForm->image) }}" alt="{{ $userForm->name }}"
                     class="w-40 h-40 object-cover rounded-full shadow-md border-4 border-gray-200">
            @else
                <div class="w-40 h-40 flex items-center justify-center bg-gray-200 rounded-full text-gray-500 text-lg font-semibold">
                    No Image
                </div>
            @endif
        </div>

        {{-- User Info --}}
        <div class="flex-1 space-y-3">
            <p class="text-lg"><span class="font-semibold text-gray-700">Name:</span> {{ $userForm->name }}</p>
            <p class="text-lg"><span class="font-semibold text-gray-700">Email:</span> {{ $userForm->email }}</p>
            <p class="text-lg"><span class="font-semibold text-gray-700">Message:</span> {{ $userForm->message ?? 'No message provided' }}</p>
        </div>
    </div>

    <div class="mt-8 flex gap-3">
        <a href="{{ route('user_forms.edit', $userForm->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
             Edit
        </a>

        <form action="{{ route('user_forms.destroy', $userForm->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                 Delete
            </button>
        </form>
    </div>
</div>
@endsection

