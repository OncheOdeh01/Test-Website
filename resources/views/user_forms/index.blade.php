@extends('layouts.app')

@section('title', 'User List')

@section('content')
<h2 class="text-2xl font-bold mb-6">User List</h2>

@if(session('success'))
<div class="bg-green-100 text-green-800 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<table class="min-w-full bg-white rounded-lg shadow-md">
    <thead class="bg-gray-800 text-white">
        <tr>
            <th class="py-2 px-4">Name</th>
            <th class="py-2 px-4">Email</th>
            <th class="py-2 px-4">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($userForms as $user)
        <tr class="border-b hover:bg-gray-100 transition">
            <td class="py-2 px-4">{{ $user->name }}</td>
            <td class="py-2 px-4">{{ $user->email }}</td>
            <td class="px-4 py-2">
                <a href="{{ route('user_forms.show', $user->id) }}" class="bg-gray-500 text-white px-3 py-1 rounded text-sm hover:bg-gray-600 mr-1">
                    View
                </a>
                <a href="{{ route('user_forms.edit', $user->id) }}" class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600 mr-1">Edit</a>
                <form action="{{ route('user_forms.destroy', $user->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>

        </tr>
        @endforeach
    </tbody>
</table>
@endsection
