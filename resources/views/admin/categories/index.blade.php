@extends('admin.layouts.app')

@section('content')
    <div class="container py-5">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Categories</h2>
                <p class="text-muted mb-0">Manage your categories</p>
            </div>

            <a href="{{ route('categories.create') }}"
               class="btn btn-primary px-4 shadow-sm rounded-pill">
                + Add Category
            </a>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="alert alert-success shadow-sm rounded-3">
                {{ session('success') }}
            </div>
        @endif

        {{-- CARD TABLE --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Name</th>
                        <th class="text-center" width="250">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($categories as $category)
                        <tr class="category-row">
                            <td class="ps-4 fw-semibold text-muted">
                                {{ $category->id }}
                            </td>

                            <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                                {{ $category->name }}
                            </span>
                            </td>

                            <td class="text-center">

                                <a href="{{ route('categories.show', $category->id) }}"
                                   class="btn btn-sm btn-outline-info rounded-pill px-3">
                                    View
                                </a>

                                <a href="{{ route('categories.edit', $category->id) }}"
                                   class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                    Edit
                                </a>

                                <form action="{{ route('categories.destroy', $category->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Delete this category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                        Delete
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">
                                No categories found.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION --}}
        <div class="mt-4 d-flex justify-content-center">
            {{ $categories->links('pagination::bootstrap-5') }}
        </div>

    </div>

    {{-- EXTRA STYLE --}}
    <style>
        .category-row {
            transition: all 0.25s ease;
        }

        .category-row:hover {
            background-color: #f8f9fa;
            transform: scale(1.01);
        }
    </style>

@endsection
