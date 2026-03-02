@extends('admin.layout')

@section('title', 'إضافة قسم جديد')
@section('page-title', 'إضافة قسم جديد')

@section('content')
<div class="card">
    <form action="{{ route('admin.sections.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">اسم القسم *</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label for="description">الوصف</label>
            <textarea id="description" name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label for="icon">الأيقونة (class أو path)</label>
            <input type="text" id="icon" name="icon" class="form-control" value="{{ old('icon') }}" placeholder="مثال: fa fa-icon">
        </div>

        <div class="form-group">
            <label for="order">الترتيب</label>
            <input type="number" id="order" name="order" class="form-control" value="{{ old('order', 0) }}" min="0">
        </div>

        <div class="form-group">
            <div class="form-check">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active') ? 'checked' : 'checked' }}>
                <label for="is_active">نشط</label>
            </div>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">حفظ</button>
            <a href="{{ route('admin.sections') }}" class="btn btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection

