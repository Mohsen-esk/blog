@extends('layouts.app')

@section('title', 'ویرایش مقاله')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title">ویرایش مقاله: {{ $article->title }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('articles.update', $article->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="title" class="form-label">عنوان مقاله</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                           id="title" name="title" value="{{ old('title', $article->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label">دسته‌بندی</label>
                    <select class="form-select @error('category_id') is-invalid @enderror" 
                            id="category_id" name="category_id" required>
                        <option value="">انتخاب کنید</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }} ({{ $category->type == 'pro' ? 'حرفه‌ای' : 'عادی' }})
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="type" class="form-label">نوع مقاله</label>
                    <select class="form-select @error('type') is-invalid @enderror" 
                            id="type" name="type" required>
                        <option value="normal" {{ old('type', $article->type) == 'normal' ? 'selected' : '' }}>عادی</option>
                        <option value="pro" {{ old('type', $article->type) == 'pro' ? 'selected' : '' }}>حرفه‌ای</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="mb-3">
                <label for="content" class="form-label">محتوای مقاله</label>
                <textarea class="form-control @error('content') is-invalid @enderror" 
                          id="content" name="content" rows="8" required>{{ old('content', $article->content) }}</textarea>
                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">بروزرسانی مقاله</button>
                <a href="{{ route('articles.index') }}" class="btn btn-secondary">انصراف</a>
            </div>
        </form>
    </div>
</div>
@endsection