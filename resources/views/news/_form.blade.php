@csrf

<div class="form-group mb-3">
    <label>التاريخ</label>
    <input type="date" name="date" class="form-control"
        value="{{ old('date', isset($news) ? $news->date->format('Y-m-d') : '') }}">
    @error('date')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="form-group mb-3">
    <label>العنوان</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $news->title ?? '') }}">
    @error('title')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="form-group mb-3">
    <label>الوصف</label>
    <textarea name="description" class="form-control" rows="5">{{ old('description', $news->description ?? '') }}</textarea>
    @error('description')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<button class="btn btn-primary">حفظ</button>
