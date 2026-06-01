@extends('adminlte::page')

@section('title', 'الشهادات')

@section('content_header')
    <h1>الشهادات</h1>
@stop

@section('content')
    <a href="{{ route('certificates.create') }}" class="btn btn-primary mb-3">إضافة شهادة جديدة</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @foreach ($certificates as $certificate)
            <div class="col-md-3 mb-3">
                <div class="card">
                    @if ($certificate->image)
                        <img src="{{ asset('storage/' . $certificate->image) }}" class="card-img-top"
                            style="height:150px; object-fit:cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $certificate->name }}</h5>
                        <a href="{{ route('certificates.edit', $certificate->id) }}"
                            class="btn btn-sm btn-warning">تعديل</a>
                        <form action="{{ route('certificates.destroy', $certificate->id) }}" method="POST"
                            style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $certificates->links('pagination::bootstrap-5') }}
    </div>

@stop
