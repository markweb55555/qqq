@extends('layouts.admin')
@section('title', $plan ? 'Edit Plan' : 'Create Plan')

@section('content')
<form method="POST" action="{{ $plan ? route('admin.plans.update', $plan) : route('admin.plans.store') }}" class="max-w-3xl bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 space-y-4">
    @csrf @if($plan) @method('PUT') @endif
    <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-sm font-medium mb-1">Name</label><input type="text" name="name" value="{{ old('name', $plan?->name) }}" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
        <div><label class="block text-sm font-medium mb-1">Slug</label><input type="text" name="slug" value="{{ old('slug', $plan?->slug) }}" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
    </div>
    <div><label class="block text-sm font-medium mb-1">Description</label><textarea name="description" rows="2" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5">{{ old('description', $plan?->description) }}</textarea></div>
    <div class="grid grid-cols-3 gap-4">
        <div><label class="block text-sm font-medium mb-1">Price Monthly ($)</label><input type="number" step="0.01" name="price_monthly" value="{{ old('price_monthly', $plan?->price_monthly ?? 0) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
        <div><label class="block text-sm font-medium mb-1">Price Yearly ($)</label><input type="number" step="0.01" name="price_yearly" value="{{ old('price_yearly', $plan?->price_yearly ?? 0) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
        <div><label class="block text-sm font-medium mb-1">Price Lifetime ($)</label><input type="number" step="0.01" name="price_lifetime" value="{{ old('price_lifetime', $plan?->price_lifetime ?? 0) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-sm font-medium mb-1">Max Videos/Month (-1 unlimited)</label><input type="number" name="max_videos_per_month" value="{{ old('max_videos_per_month', $plan?->max_videos_per_month ?? 3) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
        <div><label class="block text-sm font-medium mb-1">Max Video Duration (min)</label><input type="number" name="max_video_duration_minutes" value="{{ old('max_video_duration_minutes', $plan?->max_video_duration_minutes ?? 5) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
    </div>
    <div><label class="block text-sm font-medium mb-1">Export Formats</label>
        <div class="flex space-x-4">
            @foreach(['pdf', 'markdown', 'html'] as $format)
            <label class="flex items-center"><input type="checkbox" name="export_formats[]" value="{{ $format }}" {{ in_array($format, old('export_formats', $plan?->export_formats ?? ['markdown'])) ? 'checked' : '' }} class="rounded mr-2"> {{ strtoupper($format) }}</label>
            @endforeach
        </div>
    </div>
    <div class="flex flex-wrap gap-4">
        <label class="flex items-center"><input type="checkbox" name="watermark" value="1" {{ old('watermark', $plan?->watermark) ? 'checked' : '' }} class="rounded mr-2"> Watermark</label>
        <label class="flex items-center"><input type="checkbox" name="priority_processing" value="1" {{ old('priority_processing', $plan?->priority_processing) ? 'checked' : '' }} class="rounded mr-2"> Priority Processing</label>
        <label class="flex items-center"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $plan?->is_active ?? true) ? 'checked' : '' }} class="rounded mr-2"> Active</label>
    </div>
    <div><label class="block text-sm font-medium mb-1">Sort Order</label><input type="number" name="sort_order" value="{{ old('sort_order', $plan?->sort_order ?? 0) }}" class="w-32 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
    <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-sm font-medium mb-1">Stripe Monthly Price ID</label><input type="text" name="stripe_price_monthly_id" value="{{ old('stripe_price_monthly_id', $plan?->stripe_price_monthly_id) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
        <div><label class="block text-sm font-medium mb-1">Stripe Yearly Price ID</label><input type="text" name="stripe_price_yearly_id" value="{{ old('stripe_price_yearly_id', $plan?->stripe_price_yearly_id) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
    </div>
    <div class="flex space-x-2"><button type="submit" class="px-6 py-2.5 bg-primary-600 text-white rounded-lg font-medium">{{ $plan ? 'Update' : 'Create' }} Plan</button><a href="{{ route('admin.plans') }}" class="px-4 py-2.5 bg-gray-100 dark:bg-gray-700 rounded-lg font-medium">Cancel</a></div>
</form>
@endsection
