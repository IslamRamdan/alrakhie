@extends('adminlte::page')

@section('title', 'قائمة الشركاء')
@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>قائمة شركائنا</h2>
            <a href="{{ route('partners.create') }}" class="btn btn-primary">إضافة شريك</a>
        </div>


        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif


        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>اللوجو</th>
                    <th>اسم الشركة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($partners as $partner)
                    <tr>
                        <td>{{ $partner->id }}</td>
                        <td style="width:120px;">
                            @if ($partner->logo)
                                <a href="{{ asset('storage/' . $partner->logo) }}">
                                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="logo"
                                        style="max-height:60px;" />
                                </a>
                            @else
                                —
                            @endif
                        </td>

                        <td>{{ $partner->name }}</td>
                        <td style="width:180px;">
                            <a href="{{ route('partners.edit', $partner) }}" class="btn btn-sm btn-warning">تعديل</a>
                            <form action="{{ route('partners.destroy', $partner) }}" method="POST"
                                style="display:inline-block;" onsubmit="return confirm('هل أنت متأكد؟');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">حذف</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>


        <div class="mt-4 d-flex justify-content-center">
            {{ $partners->links('pagination::bootstrap-5') }}
        </div>

    </div>
@endsection
