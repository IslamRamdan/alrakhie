@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h5>تغيير بيانات الشركة</h5>
        </div>

        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('video.save') }}" method="POST">
                @csrf

                {{-- رابط الفيديو --}}
                <div class="form-group mb-3">
                    <label>لينك الفيديو</label>
                    <input type="url" name="video_url" class="form-control" placeholder="https://youtube.com/..."
                        value="{{ $video->video_url ?? '' }}" required>
                </div>

                {{-- العنوان بالعربي --}}
                <div class="form-group mb-3">
                    <label>العنوان بالعربي</label>
                    <input type="text" name="title_ar" class="form-control" placeholder="العنوان بالعربي"
                        value="{{ $video->title_ar ?? '' }}">
                </div>

                {{-- العنوان بالإنجليزي --}}
                <div class="form-group mb-3">
                    <label>العنوان بالإنجليزي</label>
                    <input type="text" name="title_en" class="form-control" placeholder="Title in English"
                        value="{{ $video->title_en ?? '' }}">
                </div>

                {{-- العنوان بالألماني --}}
                <div class="form-group mb-3">
                    <label>العنوان بالألماني</label>
                    <input type="text" name="title_de" class="form-control" placeholder="Titel auf Deutsch"
                        value="{{ $video->title_de ?? '' }}">
                </div>

                {{-- رقم واتساب --}}
                <div class="form-group mb-3">
                    <label>رقم واتساب</label>
                    <input type="text" name="whatsapp_number" class="form-control" placeholder="رقم واتساب"
                        value="{{ $video->whatsapp_number ?? '' }}">
                </div>

                {{-- الهواتف الأخرى --}}
                <div class="form-group mb-3">
                    <label>هاتف 1</label>
                    <input type="text" name="phone1" class="form-control" value="{{ $video->phone1 ?? '' }}">
                </div>
                <div class="form-group mb-3">
                    <label>هاتف 2</label>
                    <input type="text" name="phone2" class="form-control" value="{{ $video->phone2 ?? '' }}">
                </div>
                <div class="form-group mb-3">
                    <label>هاتف 3</label>
                    <input type="text" name="phone3" class="form-control" value="{{ $video->phone3 ?? '' }}">
                </div>
                <div class="form-group mb-3">
                    <label>هاتف 4</label>
                    <input type="text" name="phone4" class="form-control" value="{{ $video->phone4 ?? '' }}">
                </div>

                {{-- البريد الإلكتروني --}}
                <div class="form-group mb-3">
                    <label>البريد الإلكتروني 1</label>
                    <input type="email" name="email1" class="form-control" value="{{ $video->email1 ?? '' }}">
                </div>
                <div class="form-group mb-3">
                    <label>البريد الإلكتروني 2</label>
                    <input type="email" name="email2" class="form-control" value="{{ $video->email2 ?? '' }}">
                </div>

                <button class="btn btn-primary mt-2">
                    تحديث
                </button>
            </form>

            {{-- معاينة الفيديو --}}
            @if (!empty($video->video_url))
                <hr>
                <iframe width="100%" height="350" src="{{ str_replace('watch?v=', 'embed/', $video->video_url) }}"
                    frameborder="0" allowfullscreen></iframe>
            @endif

        </div>
    </div>
@stop
