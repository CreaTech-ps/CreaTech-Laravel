@extends('admin.layout')

@section('title', 'إدارة الأقسام')
@section('page-title', 'إدارة الأقسام')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="color: var(--main-color); font-size: 20px; font-weight: 700;">قائمة الأقسام</h3>
        <a href="{{ route('admin.sections.create') }}" class="btn btn-success">إضافة قسم جديد</a>
    </div>

    @if($sections->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>الوصف</th>
                    <th>الأيقونة</th>
                    <th>عدد الأعمال</th>
                    <th>الترتيب</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sections as $section)
                    <tr>
                        <td>{{ $section->id }}</td>
                        <td>{{ $section->name }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($section->description, 50) }}</td>
                        <td>{{ $section->icon ?? '-' }}</td>
                        <td>{{ $section->works()->count() }}</td>
                        <td>{{ $section->order }}</td>
                        <td>
                            @if($section->is_active)
                                <span class="badge badge-success">نشط</span>
                            @else
                                <span class="badge badge-danger">غير نشط</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.sections.edit', $section->id) }}" class="btn btn-primary">تعديل</a>
                                <form action="{{ route('admin.sections.delete', $section->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('هل أنت متأكد من حذف هذا القسم؟ سيتم إزالة القسم من جميع الأعمال المرتبطة به.');">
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
        <p style="text-align: center; color: #666; padding: 20px;">لا توجد أقسام حالياً</p>
    @endif
</div>
@endsection

