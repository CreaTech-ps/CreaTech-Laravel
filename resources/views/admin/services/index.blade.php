@extends('admin.layout')

@section('title', 'إدارة الخدمات')
@section('page-title', 'إدارة الخدمات')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="color: var(--main-color); font-size: 20px; font-weight: 700;">قائمة الخدمات</h3>
        <a href="{{ route('admin.services.create') }}" class="btn btn-success">إضافة خدمة جديدة</a>
    </div>

    @if($services->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>العنوان</th>
                    <th>الوصف</th>
                    <th>الأيقونة</th>
                    <th>الصورة</th>
                    <th>الترتيب</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $service)
                    <tr>
                        <td>{{ $service->id }}</td>
                        <td>{{ $service->title }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($service->description, 50) }}</td>
                        <td>{{ $service->icon ?? '-' }}</td>
                        <td>
                            @if($service->image)
                                <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $service->order }}</td>
                        <td>
                            @if($service->is_active)
                                <span class="badge badge-success">نشط</span>
                            @else
                                <span class="badge badge-danger">غير نشط</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-primary">تعديل</a>
                                <form action="{{ route('admin.services.delete', $service->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('هل أنت متأكد من حذف هذه الخدمة؟');">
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
        <p style="text-align: center; color: #666; padding: 20px;">لا توجد خدمات حالياً</p>
    @endif
</div>
@endsection

