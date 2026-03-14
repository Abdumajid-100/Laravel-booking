@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <h2>Category Details</h2>

        <p><strong>ID:</strong> {{ $category->id }}</p>
        <p><strong>Name:</strong> {{ $category->name }}</p>

        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>
@endsection
