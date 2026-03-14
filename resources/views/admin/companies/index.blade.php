@extends('admin.layouts.app')

@section('content')
    <div class="container py-5">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold mb-1">Мои компание</h2>
                <p class="text-muted mb-0">Управляйте своим бизнесом</p>
            </div>

            <a href="{{ route('companies.create') }}"
               class="btn btn-primary px-4 py-2 shadow-sm">
                + Добавление компании
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-4">
            @forelse($companies as $company)

                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden company-card">

                        {{-- IMAGE --}}
                        <div class="position-relative">
                            <img
                                src="{{ $company->image ? asset('storage/'.$company->image) : asset('images/image.jpg') }}"
                                class="w-100"
                                style="height:220px; object-fit:cover;">

                            {{-- STATUS --}}
                            <span class="position-absolute top-0 end-0 m-3 badge px-3 py-2
                        {{ $company->is_active == 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($company->is_active) }}
                    </span>
                        </div>

                        <div class="card-body d-flex flex-column p-4">

                            {{-- NAME --}}
                            <h5 class="fw-bold mb-1">
                                {{ $company->name }}
                            </h5>

                            {{-- CATEGORY --}}
                            <p class="text-muted small mb-2">
                                {{ optional($company->category)->name ?? 'No category' }}
                            </p>

                            {{-- ADDRESS --}}
                            <p class="small text-secondary mb-3">
                                📍 {{ $company->address ?? 'No address' }}
                            </p>

                            {{-- PRICE + RATING --}}
                            <div class="d-flex justify-content-between align-items-center mb-3">

                        <span class="fw-bold text-primary fs-5">
                            ${{ number_format($company->price ?? 0, 2) }}
                        </span>

                                <span class="text-warning fw-semibold">
                            ⭐ {{ number_format($company->rating ?? 0, 1) }}
                        </span>

                            </div>

                            {{-- BUTTONS --}}
                            <div class="mt-auto d-flex justify-content-between">

                                <a href="{{ route('companies.show', $company->id) }}"
                                   class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                    View
                                </a>

                                <a href="{{ route('companies.edit', $company->id) }}"
                                   class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                    Edit
                                </a>

                                <form action="{{ route('companies.destroy', $company->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this company?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                        Delete
                                    </button>
                                </form>

                            </div>

                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center shadow-sm rounded-3">
                        No companies found.
                    </div>
                </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        <div class="mt-5 d-flex justify-content-center">
            {{ $companies->links('pagination::bootstrap-5') }}
        </div>

    </div>

    {{-- EXTRA STYLE --}}
    <style>
        .company-card {
            transition: all 0.3s ease;
        }

        .company-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
    </style>

@endsection
