@extends('admin.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Edit Product</h1>
    @include('admin.products._form', ['product' => $product])
</div>
@endsection
