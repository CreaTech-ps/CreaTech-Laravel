@extends('admin.layout')

@section('title', 'تعديل الخدمة')
@section('page-title', 'تعديل الخدمة')

@section('content')
<div class="card">
    <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">العنوان *</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $service->title) }}" required>
        </div>

        <div class="form-group">
            <label for="description">الوصف</label>
            <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $service->description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="icon">الأيقونة (class أو path)</label>
            <input type="text" id="icon" name="icon" class="form-control" value="{{ old('icon', $service->icon) }}" placeholder="مثال: fa fa-icon">
        </div>

        <div class="form-group">
            <label for="image">الصورة</label>
            @if($service->image)
                <div style="margin-bottom: 10px;">
                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" style="width: 150px; height: 150px; object-fit: cover; border-radius: 5px;">
                </div>
            @endif
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
        </div>

        <div class="form-group">
            <label for="order">الترتيب</label>
            <input type="number" id="order" name="order" class="form-control" value="{{ old('order', $service->order) }}" min="0">
        </div>

        <div class="form-group">
            <div class="form-check">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
                <label for="is_active">نشط</label>
            </div>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">تحديث</button>
            <a href="{{ route('admin.services') }}" class="btn btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection







