@extends('adminlte::page')
@section('title', 'News List')

@section('content')
    <div class="container">

        <a href="{{ route('news.create') }}" class="btn btn-primary mb-3">Add News</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Title (AR)</th>
                    <th>Title (EN)</th>
                    <th>Title (DE)</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($news as $item)
                    <tr>
                        <td>{{ $item->date }}</td>
                        <td>{{ $item->title_ar }}</td>
                        <td>{{ $item->title_en }}</td>
                        <td>{{ $item->title_de }}</td>
                        <td>
                            <a href="{{ route('news.show', $item->id) }}" class="btn btn-info btn-sm">Show</a>
                            <a href="{{ route('news.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('news.destroy', $item->id) }}" method="POST"
                                style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4 d-flex justify-content-center">
            {{ $news->links('pagination::bootstrap-5') }}
        </div>

    </div>
@endsection
