@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">Создать компанию</h2>

        <form action="{{ route('companies.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Category --}}
            <div class="mb-3">
                <label class="form-label">Категория</label>
                <select name="category_id" class="form-control" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Name --}}
            <div class="mb-3">
                <label class="form-label">Название</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            {{-- URL --}}
            <div class="mb-3">
                <label class="form-label">Сайт (URL)</label>
                <input type="text" name="url" class="form-control">
            </div>

            {{-- Description --}}
            <div class="mb-3">
                <label class="form-label">Описание</label>
                <textarea name="description" class="form-control" rows="4" required></textarea>
            </div>

            {{-- Image --}}
            <div class="mb-3">
                <label class="form-label">Фото</label>
                <input type="file" name="image" class="form-control" required>
            </div>

            {{-- Address --}}
            <div class="mb-3">
                <label class="form-label">Адрес</label>
                <input type="text" name="address" class="form-control" required>
            </div>

            {{-- Phone --}}
            <div class="mb-3">
                <label class="form-label">Телефон</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            {{-- Price --}}
            <div class="mb-3">
                <label class="form-label">Цена</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
            </div>

            {{-- Rating --}}
            <div class="mb-3">
                <label class="form-label">Рейтинг</label>
                <input type="number" step="0.01" min="0" max="5" name="rating" class="form-control" value="0">
            </div>

            {{-- Status --}}
            <div class="mb-3">
                <label class="form-label">Статус</label>
                <select name="is_active" class="form-control">
                    <option value="inactive">Inactive</option>
                    <option value="active">Active</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Создать
            </button>

        </form>
    </div>
@endsection
