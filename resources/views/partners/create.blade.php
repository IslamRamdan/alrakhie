@extends('adminlte::page')

@section('title', 'إضافة شريك جديد')

@section('content')
    <div class="container">
        <h2>إضافة شريك جديد</h2>


        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form action="{{ route('partners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">اسم الشركة</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required />
            </div>


            <div class="mb-3">
                <label class="form-label">اللوجو (صورة)</label>
                <input type="file" name="logo" class="form-control" accept="image/*" />
            </div>


            <button class="btn btn-success">حفظ</button>
            <a href="{{ route('partners.index') }}" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
@endsection
