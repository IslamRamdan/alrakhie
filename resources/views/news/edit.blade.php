@extends('adminlte::page')
@section('title', 'Edit News')

@section('content')
    <div class="container">

        <h3>Edit News</h3>

        <form action="{{ route('news.update', $news->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Date</label>
                <input type="date" name="date" class="form-control" value="{{ $news->date }}" required>
            </div>

            <hr>

            <h4>Arabic</h4>
            <div class="mb-3">
                <label>Title (AR)</label>
                <input type="text" name="title_ar" class="form-control" value="{{ $news->title_ar }}" required>
            </div>

            <div class="mb-3">
                <label>Description (AR)</label>
                <textarea name="description_ar" class="form-control" rows="4" required>{{ $news->description_ar }}</textarea>
            </div>

            <hr>

            <h4>English</h4>
            <div class="mb-3">
                <label>Title (EN)</label>
                <input type="text" name="title_en" class="form-control" value="{{ $news->title_en }}" required>
            </div>

            <div class="mb-3">
                <label>Description (EN)</label>
                <textarea name="description_en" class="form-control" rows="4" required>{{ $news->description_en }}</textarea>
            </div>

            <hr>

            <h4>Deutsch</h4>
            <div class="mb-3">
                <label>Title (DE)</label>
                <input type="text" name="title_de" class="form-control" value="{{ $news->title_de }}" required>
            </div>

            <div class="mb-3">
                <label>Description (DE)</label>
                <textarea name="description_de" class="form-control" rows="4" required>{{ $news->description_de }}</textarea>
            </div>

            <button class="btn btn-success">Update</button>
        </form>

    </div>
@endsection
