@extends('adminlte::page')

@section('title', 'إضافة شهادة')

@section('content_header')
    <h1>إضافة شهادة جديدة</h1>
@stop

@section('content')
    <a href="{{ route('certificates.index') }}" class="btn btn-secondary mb-3">رجوع</a>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('certificates.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>اسم الشهادة</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>اختر صورة الشهادة</label>
                    <input type="file" name="image" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success mt-3">حفظ</button>
            </form>
        </div>
    </div>
@stop
