@php
    $isEdit = isset($product);
@endphp

<form action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-1">Name</label>
        <input type="text" name="name" value="{{ old('name', $isEdit ? $product->name : '') }}" class="w-full border rounded px-3 py-2">
        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-1">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $isEdit ? $product->slug : '') }}" class="w-full border rounded px-3 py-2">
        @error('slug') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-1">SKU</label>
        <input type="text" name="sku" value="{{ old('sku', $isEdit ? $product->sku : '') }}" class="w-full border rounded px-3 py-2">
        @error('sku') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-1">Category</label>
        <select name="category_id" class="w-full border rounded px-3 py-2">
            <option value="">-- Select Category --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $isEdit ? $product->category_id : '') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-1">Brand</label>
        <select name="brand_id" class="w-full border rounded px-3 py-2">
            <option value="">-- Select Brand --</option>
            @foreach($brands as $brand)
                <option value="{{ $brand->id }}" {{ old('brand_id', $isEdit ? $product->brand_id : '') == $brand->id ? 'selected' : '' }}>
                    {{ $brand->name }}
                </option>
            @endforeach
        </select>
        @error('brand_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="mb-4 grid grid-cols-2 gap-4">
        <div>
            <label class="block text-gray-700 font-medium mb-1">Price</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $isEdit ? $product->price : '') }}" class="w-full border rounded px-3 py-2">
            @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-gray-700 font-medium mb-1">Sale Price</label>
            <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $isEdit ? $product->sale_price : '') }}" class="w-full border rounded px-3 py-2">
            @error('sale_price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-1">Stock</label>
        <input type="number" name="stock" value="{{ old('stock', $isEdit ? $product->stock : '') }}" class="w-full border rounded px-3 py-2">
        @error('stock') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-1">Short Description</label>
        <textarea name="short_description" class="w-full border rounded px-3 py-2">{{ old('short_description', $isEdit ? $product->short_description : '') }}</textarea>
        @error('short_description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-1">Description</label>
        <textarea name="description" class="w-full border rounded px-3 py-2">{{ old('description', $isEdit ? $product->description : '') }}</textarea>
        @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-1">Product Images</label>
        <input type="file" name="images[]" multiple class="w-full">
        @if($isEdit && $product->images)
            <div class="flex gap-2 mt-2">
                @foreach($product->images as $img)
                    <img src="{{ asset('storage/' . $img->image_path) }}" class="w-16 h-16 object-cover rounded">
                @endforeach
            </div>
        @endif
    </div>

    <div class="mb-4 flex gap-4 items-center">
        <label>
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $isEdit ? $product->is_active : true) ? 'checked' : '' }}>
            Active
        </label>

        <label>
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $isEdit ? $product->is_featured : false) ? 'checked' : '' }}>
            Featured
        </label>
    </div>

    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        {{ $isEdit ? 'Update' : 'Create' }} Product
    </button>
</form>
