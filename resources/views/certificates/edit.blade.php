@extends('adminlte::page')

@section('title', 'تعديل الشهادة')

@section('content_header')
    <h1>تعديل الشهادة</h1>
@stop

@section('content')
    <a href="{{ route('certificates.index') }}" class="btn btn-secondary mb-3">رجوع</a>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('certificates.update', $certificate->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>اسم الشهادة</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $certificate->name) }}"
                        required>
                </div>

                <div class="form-group">
                    <label>اختر صورة الشهادة</label>
                    <input type="file" name="image" class="form-control">
                    @if ($certificate->image)
                        <img src="{{ asset('storage/' . $certificate->image) }}" width="150" class="mt-2">
                    @endif
                </div>

                <button type="submit" class="btn btn-success mt-3">تحديث</button>
            </form>
        </div>
    </div>
@stop
