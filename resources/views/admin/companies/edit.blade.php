@extends('admin.layouts.app')

@section('content')
    <div class="container py-5">

        <div class="card border-0 shadow-lg rounded-4 overflow-hidden premium-card">

            {{-- HEADER --}}
            <div class="bg-dark text-white p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0">Edit Company</h3>
                    <small class="text-light opacity-75">
                        Update your business information
                    </small>
                </div>

                <a href="{{ route('companies.index') }}"
                   class="btn btn-outline-light rounded-pill px-4">
                    ← Back
                </a>
            </div>

            <div class="card-body p-5">

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('companies.update', $company->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="row g-5">
                        {{-- CATEGORY --}}
                        <div class="form-floating mb-4">
                            <select name="category_id" class="form-select">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ $company->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <label>Category</label>
                        </div>
                        {{-- LEFT SIDE --}}
                        <div class="col-lg-6">

                            <div class="form-floating mb-4">
                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       value="{{ old('name', $company->name) }}"
                                       placeholder="Company Name">
                                <label>Company Name</label>
                            </div>

                            <div class="form-floating mb-4">
                                <input type="text"
                                       name="url"
                                       class="form-control"
                                       value="{{ old('url', $company->url) }}"
                                       placeholder="Website">
                                <label>Website URL</label>
                            </div>

                            <div class="form-floating mb-4">
                            <textarea name="description"
                                      class="form-control"
                                      style="height:120px"
                                      placeholder="Description">{{ old('description', $company->description) }}</textarea>
                                <label>Description</label>
                            </div>

                            <div class="form-floating mb-4">
                                <input type="text"
                                       name="address"
                                       class="form-control"
                                       value="{{ old('address', $company->address) }}"
                                       placeholder="Address">
                                <label>Address</label>
                            </div>

                            <div class="form-floating mb-4">
                                <input type="text"
                                       name="phone"
                                       class="form-control"
                                       value="{{ old('phone', $company->phone) }}"
                                       placeholder="Phone">
                                <label>Phone</label>
                            </div>

                        </div>

                        {{-- RIGHT SIDE --}}
                        <div class="col-lg-6">

                            {{-- IMAGE PREVIEW --}}
                            <div class="mb-4 text-center">
                                <img id="preview"
                                     src="{{ $company->image ? asset('storage/'.$company->image) : asset('images/default.jpg') }}"
                                     class="img-fluid rounded-4 shadow-sm preview-img">
                            </div>

                            <div class="mb-4">
                                <input type="file"
                                       name="image"
                                       class="form-control"
                                       onchange="previewImage(event)">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="number"
                                               step="0.01"
                                               name="price"
                                               class="form-control"
                                               value="{{ old('price', $company->price) }}"
                                               placeholder="Price">
                                        <label>Price</label>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="number"
                                               step="0.01"
                                               min="0"
                                               max="5"
                                               name="rating"
                                               class="form-control"
                                               value="{{ old('rating', $company->rating) }}"
                                               placeholder="Rating">
                                        <label>Rating</label>
                                    </div>
                                </div>
                            </div>

                            {{-- STATUS TOGGLE --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Status</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="is_active"
                                           value="active"
                                        {{ $company->is_active == 'active' ? 'checked' : '' }}>
                                    <label class="form-check-label">
                                        Active
                                    </label>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="text-end mt-4">
                        <button type="submit"
                                class="btn btn-dark px-5 py-2 rounded-pill shadow">
                            Save Changes
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>

    {{-- STYLE --}}
    <style>
        .premium-card {
            backdrop-filter: blur(10px);
        }

        .preview-img {
            max-height: 250px;
            object-fit: cover;
            transition: 0.3s ease;
        }

        .preview-img:hover {
            transform: scale(1.03);
        }
    </style>

    {{-- IMAGE PREVIEW SCRIPT --}}
    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('preview');
                output.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>

@endsection
