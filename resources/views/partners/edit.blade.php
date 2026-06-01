@extends('adminlte::page')

@section('title', 'تعديل شريك')

@section('content')
    <div class="container">
        <h2>تعديل شريك</h2>


        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form action="{{ route('partners.update', $partner) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')


            <div class="mb-3">
                <label class="form-label">اسم الشركة</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $partner->name) }}" required />
            </div>


            <div class="mb-3">
                <label class="form-label">اللوجو الحالي</label>
                <div>
                    @if ($partner->logo_url)
                        <img src="{{ asset('storage/' . $partner->logo) }}" alt="logo" style="max-height:80px;" />
                    @else
                        —
                    @endif
                </div>
            </div>


            <div class="mb-3">
                <label class="form-label">تغيير اللوجو (اختياري)</label>
                <input type="file" name="logo" class="form-control" accept="image/*" />
            </div>


            <button class="btn btn-success">تحديث</button>
            <a href="{{ route('partners.index') }}" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
@endsection
