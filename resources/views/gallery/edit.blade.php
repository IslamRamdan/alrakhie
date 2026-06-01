@extends('adminlte::page')

@section('title', 'تعديل الصورة')

@section('content_header')
    <h1>تعديل الصورة</h1>
@stop

@section('content')
    <a href="{{ route('gallery.index') }}" class="btn btn-secondary mb-3">رجوع</a>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>اسم الصورة</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $gallery->name) }}"
                        required>
                </div>

                <div class="form-group">
                    <label>اختر الصورة</label>
                    <input type="file" name="image" class="form-control">
                    @if ($gallery->image)
                        <img src="{{ asset('storage/' . $gallery->image) }}" width="150" class="mt-2">
                    @endif
                </div>

                <button type="submit" class="btn btn-success mt-3">تحديث</button>
            </form>
        </div>
    </div>
@stop
