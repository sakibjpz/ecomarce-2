@extends('admin.layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Edit Brand</h1>
    @include('admin.brands._form', ['brand' => $brand])
</div>
@endsection
