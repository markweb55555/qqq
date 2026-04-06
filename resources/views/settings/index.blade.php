@extends('layouts.app')
@section('title', 'Settings')

@section('content')
<h1 class="text-2xl font-bold mb-8">Account Settings</h1>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    {{-- Profile --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-semibold mb-4">Profile</h2>
        <form method="POST" action="{{ route('settings.profile') }}">
            @csrf @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5">
                    @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Preferred Language</label>
                    <select name="preferred_language" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5">
                        @foreach($languages as $code => $name)
                        <option value="{{ $code }}" {{ $user->preferred_language === $code ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Theme</label>
                    <select name="theme" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5">
                        <option value="light" {{ $user->theme === 'light' ? 'selected' : '' }}>Light</option>
                        <option value="dark" {{ $user->theme === 'dark' ? 'selected' : '' }}>Dark</option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg text-white bg-primary-600 hover:bg-primary-700 font-medium">Save Profile</button>
            </div>
        </form>
    </div>

    {{-- Password --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-semibold mb-4">Change Password</h2>
        <form method="POST" action="{{ route('settings.password') }}">
            @csrf @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Current Password</label>
                    <input type="password" name="current_password" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5">
                    @error('current_password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">New Password</label>
                    <input type="password" name="password" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5">
                    @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5">
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg text-white bg-primary-600 hover:bg-primary-700 font-medium">Update Password</button>
            </div>
        </form>
    </div>

    {{-- Plan Info --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 lg:col-span-2">
        <h2 class="text-lg font-semibold mb-4">Subscription</h2>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Current Plan</p>
                <p class="text-xl font-bold text-primary-600">{{ ucfirst($user->plan) }}</p>
                @if($user->plan_expires_at)
                <p class="text-sm text-gray-500 mt-1">Expires: {{ $user->plan_expires_at->format('M d, Y') }}</p>
                @endif
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Videos This Month</p>
                <p class="text-xl font-bold">{{ $user->videos_used_this_month }}</p>
            </div>
            <a href="{{ route('pricing') }}" class="px-4 py-2 rounded-lg bg-primary-600 text-white hover:bg-primary-700 font-medium">{{ $user->plan === 'free' ? 'Upgrade' : 'Manage Plan' }}</a>
        </div>
    </div>
</div>
@endsection
