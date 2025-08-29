@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-4">
    <h1 class="text-2xl font-semibold mb-4">Your Profile</h1>
    <div class="bg-white p-6 rounded shadow">
        <p class="text-sm text-gray-600">Name</p>
        <div class="text-lg font-medium mb-3">{{ $user->name }}</div>

        <p class="text-sm text-gray-600">Email</p>
        <div class="text-lg font-medium mb-3">{{ $user->email }}</div>

        <div class="flex gap-3">
                <a href="{{ route('profile.edit') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Edit Profile</a>
            <a href="{{ route('user.dashboard') }}" class="bg-black text-white px-4 py-2 rounded">Back to Dashboard</a>
        
        </div>
    </div>
</div>
@endsection
