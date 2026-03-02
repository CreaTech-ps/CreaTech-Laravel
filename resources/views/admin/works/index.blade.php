@extends('admin.layout')

@section('title', 'إدارة الأعمال')
@section('page-title', 'إدارة الأعمال')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="color: var(--main-color); font-size: 20px; font-weight: 700;">قائمة الأعمال</h3>
        <a href="{{ route('admin.works.create') }}" class="btn btn-success">إضافة عمل جديد</a>
    </div>

    @if($works->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>العنوان</th>
                    <th>القسم</th>
                    <th>الوصف</th>
                    <th>الأيقونة</th>
                    <th>الصورة</th>
                    <th>الترتيب</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($works as $work)
                    <tr>
                        <td>{{ $work->id }}</td>
                        <td>{{ $work->title }}</td>
                        <td>
                            @if($work->section)
                                <span class="badge badge-success">{{ $work->section->name }}</span>
                            @else
                                <span class="badge badge-warning">بدون قسم</span>
                            @endif
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($work->description, 50) }}</td>
                        <td>{{ $work->icon ?? '-' }}</td>
                        <td>
                            @if($work->image)
                                <img src="{{ asset('storage/' . $work->image) }}" alt="{{ $work->title }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $work->order }}</td>
                        <td>
                            @if($work->is_active)
                                <span class="badge badge-success">نشط</span>
                            @else
                                <span class="badge badge-danger">غير نشط</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.works.edit', $work->id) }}" class="btn btn-primary">تعديل</a>
                                <form action="{{ route('admin.works.delete', $work->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('هل أنت متأكد من حذف هذا العمل؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">حذف</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align: center; color: #666; padding: 20px;">لا توجد أعمال حالياً</p>
    @endif
</div>
@endsection

