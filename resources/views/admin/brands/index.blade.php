@extends('admin.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Brands</h1>
        <a href="{{ route('admin.brands.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Add Brand
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-200 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Slug</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Order</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($brands as $brand)
                    <tr>
                        <td class="px-6 py-4">{{ $brand->id }}</td>
                        <td class="px-6 py-4">{{ $brand->name }}</td>
                        <td class="px-6 py-4">{{ $brand->slug }}</td>
                        <td class="px-6 py-4">{{ $brand->order }}</td>
                        <td class="px-6 py-4">
                            @if($brand->is_active)
                                <span class="px-2 py-1 bg-green-200 text-green-800 rounded">Active</span>
                            @else
                                <span class="px-2 py-1 bg-red-200 text-red-800 rounded">Inactive</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 flex gap-2">
                            <a href="{{ route('admin.brands.edit', $brand) }}" class="px-3 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500">Edit</a>
                            <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST" onsubmit="return confirm('Are you sure?');">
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
