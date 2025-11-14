@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Welcome, {{ Auth::user()->name }} 👋</h1>
    <p class="text-gray-700">You can manage users, view contacts, and access settings from the sidebar.</p>
@endsection
