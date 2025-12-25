@php
    $isEdit = isset($brand);
@endphp

<form action="{{ $isEdit ? route('admin.brands.update', $brand) : route('admin.brands.store') }}" method="POST">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-1">Name</label>
        <input type="text" name="name" value="{{ old('name', $isEdit ? $brand->name : '') }}" class="w-full border rounded px-3 py-2">
        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-1">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $isEdit ? $brand->slug : '') }}" class="w-full border rounded px-3 py-2">
        @error('slug') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-1">Order</label>
        <input type="number" name="order" value="{{ old('order', $isEdit ? $brand->order : 0) }}" class="w-full border rounded px-3 py-2">
    </div>

    <div class="mb-4 flex items-center gap-2">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $isEdit ? $brand->is_active : true) ? 'checked' : '' }}>
        <label class="text-gray-700 font-medium">Active</label>
    </div>

    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        {{ $isEdit ? 'Update' : 'Create' }} Brand
    </button>
</form>
