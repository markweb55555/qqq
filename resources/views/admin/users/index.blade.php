@extends('layouts.admin')
@section('title', 'Users')

@section('content')
<div class="flex justify-between items-center mb-6">
    <form class="flex space-x-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search users..." class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2 text-sm">
        <select name="plan" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2 text-sm">
            <option value="">All Plans</option>
            <option value="free" {{ request('plan') === 'free' ? 'selected' : '' }}>Free</option>
            <option value="pro" {{ request('plan') === 'pro' ? 'selected' : '' }}>Pro</option>
            <option value="lifetime" {{ request('plan') === 'lifetime' ? 'selected' : '' }}>Lifetime</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg text-sm">Filter</button>
    </form>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-700"><tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Plan</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Projects</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Joined</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @foreach($users as $user)
            <tr>
                <td class="px-6 py-4"><div><p class="font-medium text-sm">{{ $user->name }}</p><p class="text-xs text-gray-500">{{ $user->email }}</p></div></td>
                <td class="px-6 py-4"><span class="px-2 py-1 text-xs rounded-full font-medium bg-gray-100 dark:bg-gray-700">{{ ucfirst($user->plan) }}</span></td>
                <td class="px-6 py-4 text-sm">{{ ucfirst($user->role) }}</td>
                <td class="px-6 py-4 text-sm">{{ $user->projects_count }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $user->created_at->format('M d, Y') }}</td>
                <td class="px-6 py-4">
                    <a href="{{ route('admin.users.edit', $user) }}" class="text-sm text-primary-600 hover:underline mr-2">Edit</a>
                    <form method="POST" action="{{ route('admin.users.delete', $user) }}" class="inline" onsubmit="return confirm('Delete this user?')">@csrf @method('DELETE')<button class="text-sm text-red-600 hover:underline">Delete</button></form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $users->links() }}
@endsection
