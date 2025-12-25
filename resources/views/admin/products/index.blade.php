@extends('admin.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Products</h1>
        <a href="{{ route('admin.products.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Add Product
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-200 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Brand</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Price</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Stock</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Featured</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($products as $product)
                    <tr>
                        <td class="px-6 py-4">{{ $product->id }}</td>
                        <td class="px-6 py-4">{{ $product->name }}</td>
                        <td class="px-6 py-4">{{ $product->category?->name ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $product->brand?->name ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $product->price }}</td>
                        <td class="px-6 py-4">{{ $product->stock }}</td>
                        <td class="px-6 py-4">
                            @if($product->is_active)
                                <span class="px-2 py-1 bg-green-200 text-green-800 rounded">Active</span>
                            @else
                                <span class="px-2 py-1 bg-red-200 text-red-800 rounded">Inactive</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($product->is_featured)
                                <span class="px-2 py-1 bg-yellow-200 text-yellow-800 rounded">Yes</span>
                            @else
                                <span class="px-2 py-1 bg-gray-200 text-gray-800 rounded">No</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 flex gap-2">
                            <a href="{{ route('admin.products.edit', $product) }}" class="px-3 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
