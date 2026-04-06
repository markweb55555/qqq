@extends('layouts.admin')
@section('title', 'Edit User')

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 space-y-4">
        @csrf @method('PUT')
        <div><label class="block text-sm font-medium mb-1">Name</label><input type="text" name="name" value="{{ $user->name }}" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
        <div><label class="block text-sm font-medium mb-1">Email</label><input type="email" name="email" value="{{ $user->email }}" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
        <div class="grid grid-cols-2 gap-4">
            <div><label class="block text-sm font-medium mb-1">Role</label><select name="role" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"><option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option><option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option></select></div>
            <div><label class="block text-sm font-medium mb-1">Plan</label><select name="plan" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"><option value="free" {{ $user->plan === 'free' ? 'selected' : '' }}>Free</option><option value="pro" {{ $user->plan === 'pro' ? 'selected' : '' }}>Pro</option><option value="lifetime" {{ $user->plan === 'lifetime' ? 'selected' : '' }}>Lifetime</option></select></div>
        </div>
        <div><label class="block text-sm font-medium mb-1">New Password (leave blank to keep current)</label><input type="password" name="password" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
        <div class="flex space-x-2"><button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg font-medium">Save</button><a href="{{ route('admin.users') }}" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 rounded-lg font-medium">Cancel</a></div>
    </form>
</div>
@endsection
