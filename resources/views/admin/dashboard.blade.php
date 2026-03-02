@extends('admin.layout')

@section('title', 'لوحة التحكم')
@section('page-title', 'لوحة التحكم')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <h4>إجمالي الخدمات</h4>
        <div class="number">{{ $stats['services_count'] }}</div>
    </div>
    <div class="stat-card blue">
        <h4>الخدمات النشطة</h4>
        <div class="number">{{ $stats['active_services'] }}</div>
    </div>
    <div class="stat-card">
        <h4>إجمالي الأعمال</h4>
        <div class="number">{{ $stats['works_count'] }}</div>
    </div>
    <div class="stat-card blue">
        <h4>الأعمال النشطة</h4>
        <div class="number">{{ $stats['active_works'] }}</div>
    </div>
    <div class="stat-card">
        <h4>طلبات التواصل</h4>
        <div class="number">{{ $stats['contact_requests'] }}</div>
    </div>
    <div class="stat-card blue">
        <h4>الرسائل غير المقروءة</h4>
        <div class="number">{{ $stats['unread_requests'] }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>آخر طلبات التواصل</h3>
    </div>
    @if($recent_contacts->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>البريد الإلكتروني</th>
                    <th>الهاتف</th>
                    <th>الموضوع</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recent_contacts as $contact)
                    <tr>
                        <td>{{ $contact->name }}</td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->phone ?? '-' }}</td>
                        <td>{{ $contact->subject }}</td>
                        <td>
                            @if($contact->status === 'new')
                                <span class="badge badge-warning">جديد</span>
                            @else
                                <span class="badge badge-success">مقروء</span>
                            @endif
                        </td>
                        <td>{{ $contact->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.contacts.show', $contact->id) }}" class="btn btn-primary" style="padding: 5px 15px; font-size: 12px;">عرض</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align: center; color: #666; padding: 20px;">لا توجد طلبات تواصل حالياً</p>
    @endif
</div>
@endsection







