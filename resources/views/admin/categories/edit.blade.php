@extends('admin.layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Edit Category</h1>
    @include('admin.categories._form', ['category' => $category])
</div>
@endsection
