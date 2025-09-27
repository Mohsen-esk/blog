@extends('layouts.app')

@section('title', 'ویرایش دسته‌بندی')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title">ویرایش دسته‌بندی: {{ $category->name }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">نام دسته‌بندی</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name', $category->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="type" class="form-label">نوع دسته‌بندی</label>
                    <select class="form-select @error('type') is-invalid @enderror" 
                            id="type" name="type" required>
                        <option value="normal" {{ old('type', $category->type) == 'normal' ? 'selected' : '' }}>عادی</option>
                        <option value="pro" {{ old('type', $category->type) == 'pro' ? 'selected' : '' }}>حرفه‌ای</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">بروزرسانی دسته‌بندی</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">انصراف</a>
            </div>
        </form>
    </div>
</div>
@endsection