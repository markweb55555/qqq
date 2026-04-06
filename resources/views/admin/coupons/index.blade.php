@extends('layouts.admin')
@section('title', 'Coupons')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-semibold">Coupons</h2>
    <a href="{{ route('admin.coupons.create') }}" class="px-4 py-2 bg-primary-600 text-white rounded-lg text-sm font-medium">+ New Coupon</a>
</div>
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-700"><tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Discount</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Used</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Expires</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($coupons as $coupon)
            <tr>
                <td class="px-6 py-4 font-mono font-bold text-sm">{{ $coupon->code }}</td>
                <td class="px-6 py-4 text-sm">{{ $coupon->type === 'percentage' ? $coupon->value . '%' : '$' . $coupon->value }}</td>
                <td class="px-6 py-4 text-sm">{{ $coupon->used_count }}{{ $coupon->max_uses ? '/' . $coupon->max_uses : '' }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $coupon->expires_at?->format('M d, Y') ?? 'Never' }}</td>
                <td class="px-6 py-4"><span class="px-2 py-1 text-xs rounded-full {{ $coupon->isValid() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $coupon->isValid() ? 'Valid' : 'Invalid' }}</span></td>
                <td class="px-6 py-4"><form method="POST" action="{{ route('admin.coupons.delete', $coupon) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-sm text-red-600 hover:underline">Delete</button></form></td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No coupons yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $coupons->links() }}
@endsection
