@extends('adminlte::page')

@section('title', 'المعرض')

@section('content_header')
    <h1>المعرض</h1>
@stop

@section('content')
    <a href="{{ route('gallery.create') }}" class="btn btn-primary mb-3">إضافة صورة جديدة</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @foreach ($galleries as $item)
            <div class="col-md-3 mb-3">
                <div class="card">
                    @if ($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top"
                            style="height:150px; object-fit:cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $item->name }}</h5>
                        <a href="{{ route('gallery.edit', $item->id) }}" class="btn btn-sm btn-warning">تعديل</a>
                        <form action="{{ route('gallery.destroy', $item->id) }}" method="POST"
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
        {{ $galleries->links('pagination::bootstrap-5') }}
    </div>

@stop
