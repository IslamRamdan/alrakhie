@extends('adminlte::page')

@section('title', 'الإنجازات')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">قائمة الإنجازات</h3>

            <div class="card-tools">
                <a href="{{ route('achievements.create') }}" class="btn btn-primary btn-sm">
                    إضافة إنجاز
                </a>
            </div>
        </div>

        <div class="card-body">

            {{-- رسالة نجاح --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-bordered table-striped text-center">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>العنوان (عربي)</th>
                        <th>الوصف (عربي)</th>
                        <th>العنوان (إنجليزي)</th>
                        <th>الوصف (إنجليزي)</th>
                        <th>العنوان (DE)</th>
                        <th>الوصف (DE)</th>
                        <th>الإجراءات</th> {{-- ⭐ --}}
                    </tr>
                </thead>
                <tbody>
                    @foreach ($achievements as $achievement)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $achievement->title_ar }}</td>
                            <td>{!! $achievement->description_ar !!}</td>
                            <td>{{ $achievement->title_en }}</td>
                            <td>{!! $achievement->description_en !!}</td>
                            <td>{{ $achievement->title_de }}</td>
                            <td>{!! $achievement->description_de !!}</td>

                            {{-- الإجراءات --}}
                            <td>
                                <a href="{{ route('achievements.edit', $achievement->id) }}"
                                    class="btn btn-warning btn-sm mb-1">
                                    تعديل
                                </a>

                                <form action="{{ route('achievements.destroy', $achievement->id) }}" method="POST"
                                    style="display:inline-block">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('هل أنت متأكد من حذف هذا الإنجاز؟')">
                                        حذف
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
@endsection
