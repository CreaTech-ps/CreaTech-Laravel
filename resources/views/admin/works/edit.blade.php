@extends('admin.layout')

@section('title', 'تعديل العمل')
@section('page-title', 'تعديل العمل')

@section('content')
<div class="card">
    <form action="{{ route('admin.works.update', $work->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">العنوان *</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $work->title) }}" required>
        </div>

        <div class="form-group">
            <label for="description">الوصف</label>
            <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $work->description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="icon">الأيقونة (class أو path)</label>
            <input type="text" id="icon" name="icon" class="form-control" value="{{ old('icon', $work->icon) }}" placeholder="مثال: fa fa-icon">
        </div>

        <div class="form-group">
            <label for="image">الصورة</label>
            @if($work->image)
                <div style="margin-bottom: 10px;">
                    <img src="{{ asset('storage/' . $work->image) }}" alt="{{ $work->title }}" style="width: 150px; height: 150px; object-fit: cover; border-radius: 5px;">
                </div>
            @endif
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
        </div>

        <div class="form-group">
            <label for="section_id">القسم</label>
            <select id="section_id" name="section_id" class="form-control">
                <option value="">-- اختر القسم --</option>
                @foreach($sections as $section)
                    <option value="{{ $section->id }}" {{ old('section_id', $work->section_id) == $section->id ? 'selected' : '' }}>
                        {{ $section->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="order">الترتيب</label>
            <input type="number" id="order" name="order" class="form-control" value="{{ old('order', $work->order) }}" min="0">
        </div>

        <div class="form-group">
            <div class="form-check">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $work->is_active) ? 'checked' : '' }}>
                <label for="is_active">نشط</label>
            </div>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">تحديث</button>
            <a href="{{ route('admin.works') }}" class="btn btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection







