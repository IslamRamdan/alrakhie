@extends('adminlte::page')

@section('title', 'News Details')

@section('content')
    <div class="container">

        <h3>News Details</h3>

        <p><strong>Date:</strong> {{ $news->date }}</p>

        <hr>

        <h4>Arabic</h4>
        <p><strong>{{ $news->title_ar }}</strong></p>
        <p>{{ $news->description_ar }}</p>

        <hr>

        <h4>English</h4>
        <p><strong>{{ $news->title_en }}</strong></p>
        <p>{{ $news->description_en }}</p>

        <hr>

        <h4>Deutsch</h4>
        <p><strong>{{ $news->title_de }}</strong></p>
        <p>{{ $news->description_de }}</p>

    </div>
@endsection
