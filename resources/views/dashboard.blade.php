@extends('layouts.app')

@section('title', 'داشبورد')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">داشبورد مدیریت</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card text-center bg-primary text-white mb-3">
                            <div class="card-body">
                                <h3>{{ \App\Models\Article::count() }}</h3>
                                <p>تعداد مقالات</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card text-center bg-success text-white mb-3">
                            <div class="card-body">
                                <h3>{{ \App\Models\Category::count() }}</h3>
                                <p>تعداد دسته‌بندی‌ها</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container text-center mt-4">
    <a href="{{ route('home') }}" class="btn btn-primary">
        <i class="bi bi-arrow-left"></i> برگشت به صفحه اصلی
    </a>
</div>
<form action="{{ route('profile.update') }}" method="POST">
    @csrf
    @method('PATCH')
    <label for="name">نام جدید:</label>
    <input type="text" name="name" id="name" value="{{ auth()->user()->name }}" required>
    <button type="submit">به‌روزرسانی نام</button>
</form>
@endsection