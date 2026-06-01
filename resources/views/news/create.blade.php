@extends('adminlte::page')
@section('title', 'Add News')

@section('content')
    <div class="container">

        <h3>Add News</h3>

        <form action="{{ route('news.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Date</label>
                <input type="date" name="date" class="form-control" required>
            </div>

            <hr>

            <h4>Arabic</h4>
            <div class="mb-3">
                <label>Title (AR)</label>
                <input type="text" name="title_ar" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Description (AR)</label>
                <textarea name="description_ar" class="form-control" rows="4" required></textarea>
            </div>

            <hr>

            <h4>English</h4>
            <div class="mb-3">
                <label>Title (EN)</label>
                <input type="text" name="title_en" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Description (EN)</label>
                <textarea name="description_en" class="form-control" rows="4" required></textarea>
            </div>

            <hr>

            <h4>Deutsch</h4>
            <div class="mb-3">
                <label>Title (DE)</label>
                <input type="text" name="title_de" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Description (DE)</label>
                <textarea name="description_de" class="form-control" rows="4" required></textarea>
            </div>

            <button class="btn btn-success">Save</button>
        </form>

    </div>
@endsection
