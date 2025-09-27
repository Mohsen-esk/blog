@extends('layouts.app')

@section('title', 'مدیریت مقالات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>مدیریت مقالات</h4>
    <a href="{{ route('articles.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> مقاله جدید
    </a>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">لیست مقالات</h5>
        <form action="{{ route('articles.index') }}" method="GET" class="search-form">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="جستجو..." 
                       value="{{ $search }}">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
    </div>
    <div class="card-body">
        @if($articles->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>عنوان</th>
                            <th>دسته‌بندی</th>
                            <th>نوع</th>
                            <th>تاریخ ایجاد</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($articles as $article)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $article->title }}</td>
                            <td>{{ $article->category->name }}</td>
                            <td>
                                <span class="badge {{ $article->type == 'pro' ? 'bg-success' : 'bg-info' }}">
                                    {{ $article->type == 'pro' ? 'حرفه‌ای' : 'عادی' }}
                                </span>
                            </td>
                            <!-- استفاده از تاریخ میلادی با فرمت داخلی لاراول -->
                            <td>{{ $article->created_at->format('Y/m/d') }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('articles.show', $article->id) }}" 
                                       class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('articles.edit', $article->id) }}" 
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('articles.destroy', $article->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('آیا مطمئن هستید؟')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $articles->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-journal-x" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">مقاله‌ای یافت نشد.</p>
                <a href="{{ route('articles.create') }}" class="btn btn-primary mt-2">
                    ایجاد مقاله جدید
                </a>
            </div>
        @endif
    </div>
</div><div class="container text-center mt-4">
    <a href="{{ route('home') }}" class="btn btn-primary">
        <i class="bi bi-arrow-left"></i> برگشت به صفحه اصلی
    </a>
</div>
@endsection