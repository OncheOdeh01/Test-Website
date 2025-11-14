@extends('layouts.app')

@section('title', 'Contacts')

@section('content')
<h2 class="text-2xl font-bold mb-6">Contact List</h2>

<table class="min-w-full bg-white rounded-lg shadow-md">
    <thead class="bg-gray-800 text-white">
        <tr>
            <th class="py-2 px-4">Name</th>
            <th class="py-2 px-4">Email</th>
            <th class="py-2 px-4">Phone</th>
            <th class="py-2 px-4">Message</th>
        </tr>
    </thead>
    <tbody>
        @foreach (\App\Models\Contact::all() as $contact)
        <tr class="border-b">
            <td class="py-2 px-4">{{ $contact->name }}</td>
            <td class="py-2 px-4">{{ $contact->email }}</td>
            <td class="py-2 px-4">{{ $contact->phone }}</td>
            <td class="py-2 px-4">{{ $contact->message }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
