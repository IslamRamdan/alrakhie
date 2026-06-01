@extends('adminlte::page')

@section('title', 'إضافة إنجاز')

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">إضافة إنجاز جديد</h3>
        </div>

        <form method="POST" action="{{ route('achievements.store') }}">
            @csrf
            <div class="card-body">

                {{-- العناوين --}}
                <div class="form-group">
                    <label>العنوان (عربي)</label>
                    <input type="text" name="title_ar" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>العنوان (إنجليزي)</label>
                    <input type="text" name="title_en" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>العنوان (DE)</label>
                    <input type="text" name="title_de" class="form-control" required>
                </div>

                {{-- الوصف --}}
                <div class="form-group">
                    <label>الوصف (عربي)</label>
                    <textarea id="editor_ar" name="description_ar"></textarea>
                </div>

                <div class="form-group">
                    <label>الوصف (إنجليزي)</label>
                    <textarea id="editor_en" name="description_en"></textarea>
                </div>

                <div class="form-group">
                    <label>الوصف (DE)</label>
                    <textarea id="editor_de" name="description_de"></textarea>
                </div>

            </div>

            <div class="card-footer">
                <button class="btn btn-success">حفظ</button>
                <a href="{{ route('achievements.index') }}" class="btn btn-secondary">رجوع</a>
            </div>
        </form>
    </div>
@endsection

@section('js')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.0.0/classic/ckeditor.js"></script>
    <script>
        function initCKEditor(id, lang) {
            ClassicEditor.create(document.querySelector(id), {
                language: lang,
                toolbar: ['bold', 'italic', 'underline', 'bulletedList', 'numberedList', 'link', 'blockQuote',
                    'undo', 'redo'
                ]
            }).catch(error => console.error(error));
        }

        initCKEditor('#editor_ar', 'ar');
        initCKEditor('#editor_en', 'en');
        initCKEditor('#editor_de', 'de');
    </script>
@endsection
