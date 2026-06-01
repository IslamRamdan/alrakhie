@extends('adminlte::page')

@section('title', 'إضافة صورة للمعرض')

@section('content_header')
    <h1>إضافة صورة جديدة</h1>
@stop

@section('content')
    <a href="{{ route('gallery.index') }}" class="btn btn-secondary mb-3">رجوع</a>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>اسم الصورة</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>اختر الصورة</label>
                    <input type="file" name="image" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success mt-3">حفظ</button>
            </form>
        </div>
    </div>
@stop
