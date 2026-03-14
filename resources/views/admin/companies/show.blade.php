@extends('admin.layouts.app')

@section('content')
    <div class="container py-5">

        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

            {{-- HERO IMAGE --}}
            <div style="position:relative;">
                <img src="{{ asset('storage/'.$company->image) }}"
                     class="w-100"
                     style="height:400px; object-fit:cover;">

                <div style="position:absolute; bottom:20px; left:30px; color:white;">
                    <h1 class="fw-bold">
                        {{ $company->name }}
                    </h1>

                    <div class="fs-5">
                        ⭐ {{ number_format($company->rating, 1) }}
                    </div>
                </div>
            </div>

            <div class="card-body p-5">

                {{-- STATUS --}}
                <div class="mb-3">
                    @if($company->is_active === 'active')
                        <span class="badge bg-success fs-6 px-3 py-2">
                        Active
                    </span>
                    @else
                        <span class="badge bg-danger fs-6 px-3 py-2">
                        Inactive
                    </span>
                    @endif
                </div>

                {{-- PRICE --}}
                <h2 class="text-primary fw-bold mb-4">
                    ${{ number_format($company->price, 2) }}
                    <small class="text-muted fs-6">/ booking</small>
                </h2>

                {{-- DESCRIPTION --}}
                <p class="text-muted fs-5">
                    {{ $company->description }}
                </p>

                <hr class="my-4">

                {{-- INFO GRID --}}
                <div class="row g-4">

                    <div class="col-md-6">
                        <div class="p-4 bg-light rounded-4 h-100">
                            <h6 class="text-muted">📍 Address</h6>
                            <h5>{{ $company->address }}</h5>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-4 bg-light rounded-4 h-100">
                            <h6 class="text-muted">📞 Phone</h6>
                            <h5>{{ $company->phone }}</h5>
                        </div>
                    </div>

                    @if($company->url)
                        <div class="col-md-6">
                            <div class="p-4 bg-light rounded-4 h-100">
                                <h6 class="text-muted">🌐 Website</h6>
                                <a href="{{ $company->url }}" target="_blank" class="fs-5">
                                    Visit Website
                                </a>
                            </div>
                        </div>
                    @endif

                    <div class="col-md-6">
                        <div class="p-4 bg-light rounded-4 h-100">
                            <h6 class="text-muted">📂 Category</h6>
                            <h5>{{ $company->category->name ?? '-' }}</h5>
                        </div>
                    </div>

                </div>

                <div class="text-end mt-5">
                    <a href="{{ route('companies.index') }}" class="btn btn-outline-dark px-4">
                        ← Back
                    </a>
                </div>

            </div>
        </div>

    </div>
@endsection
