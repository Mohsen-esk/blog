@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">{{ $category->name }}</h5>
        <span class="badge {{ $category->type == 'pro' ? 'bg-success' : 'bg-info' }}">
            {{ $category->type == 'pro' ? 'حرفه‌ای' : 'عادی' }}
        </span>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <strong>نوع:</strong> {{ $category->type == 'pro' ? 'حرفه‌ای' : 'عادی' }}
            </div>
            <div class="col-md-6">
                <strong>تاریخ ایجاد:</strong> {{ jdate($category->created_at)->format('Y/m/d H:i') }}
            </div>
        </div>
        
        @if($category->articles->count() > 0)
            <div class="mb-4">
                <h6>مقالات این دسته‌بندی ({{ $category->articles->count() }} مقاله):</h6>
                <div class="list-group">
                    @foreach($category->articles as $article)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $article->title }}</strong>
                            <br>
                            <small class="text-muted">نوع: {{ $article->type == 'pro' ? 'حرفه‌ای' : 'عادی' }}</small>
                        </div>
                        <span class="badge bg-secondary">
                            {{ jdate($article->created_at)->format('Y/m/d') }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="alert alert-info">
                هیچ مقاله‌ای در این دسته‌بندی وجود ندارد.
            </div>
        @endif
        
        <div class="d-flex gap-2">
            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> ویرایش
            </a>
            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('آیا مطمئن هستید؟')">
                    <i class="bi bi-trash"></i> حذف
                </button>
            </form>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-right"></i> بازگشت
            </a>
        </div>
    </div>
</div>
@endsection