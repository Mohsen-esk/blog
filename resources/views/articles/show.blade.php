@extends('layouts.app')

@section('title', $article->title)

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">{{ $article->title }}</h5>
        <span class="badge {{ $article->type == 'pro' ? 'bg-success' : 'bg-info' }}">
            {{ $article->type == 'pro' ? 'حرفه‌ای' : 'عادی' }}
        </span>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <strong>دسته‌بندی:</strong> {{ $article->category->name }}
            </div>
            <div class="col-md-6">
                <strong>تاریخ ایجاد:</strong> {{ jdate($article->created_at)->format('Y/m/d H:i') }}
            </div>
        </div>
        
        <div class="mb-4">
            <h6>محتوای مقاله:</h6>
            <div class="border p-4 rounded bg-light">
                {!! nl2br(e($article->content)) !!}
            </div>
        </div>
        
        <div class="d-flex gap-2">
            <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> ویرایش
            </a>
            <form action="{{ route('articles.destroy', $article->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('آیا مطمئن هستید؟')">
                    <i class="bi bi-trash"></i> حذف
                </button>
            </form>
            <a href="{{ route('articles.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-right"></i> بازگشت
            </a>
        </div>
    </div>
</div>
@endsection