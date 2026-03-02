@extends('admin.layout')

@section('title', 'عرض رسالة')
@section('page-title', 'عرض رسالة')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>تفاصيل الرسالة</h3>
    </div>

    <div class="form-group">
        <label>الاسم</label>
        <div style="padding: 10px; background: #f8f9fa; border-radius: 5px;">{{ $contact->name }}</div>
    </div>

    <div class="form-group">
        <label>البريد الإلكتروني</label>
        <div style="padding: 10px; background: #f8f9fa; border-radius: 5px;">{{ $contact->email }}</div>
    </div>

    @if($contact->phone)
        <div class="form-group">
            <label>الهاتف</label>
            <div style="padding: 10px; background: #f8f9fa; border-radius: 5px;">{{ $contact->phone }}</div>
        </div>
    @endif

    <div class="form-group">
        <label>الموضوع</label>
        <div style="padding: 10px; background: #f8f9fa; border-radius: 5px;">{{ $contact->subject }}</div>
    </div>

    <div class="form-group">
        <label>الرسالة</label>
        <div style="padding: 15px; background: #f8f9fa; border-radius: 5px; white-space: pre-wrap;">{{ $contact->message }}</div>
    </div>

    <div class="form-group">
        <label>الحالة</label>
        <div>
            @if($contact->status === 'new')
                <span class="badge badge-warning">جديد</span>
            @else
                <span class="badge badge-success">مقروء</span>
            @endif
        </div>
    </div>

    <div class="form-group">
        <label>تاريخ الإرسال</label>
        <div style="padding: 10px; background: #f8f9fa; border-radius: 5px;">{{ $contact->created_at->format('Y-m-d H:i:s') }}</div>
    </div>

    <div style="display: flex; gap: 10px; margin-top: 20px;">
        <a href="{{ route('admin.contacts') }}" class="btn btn-secondary">رجوع</a>
        <form action="{{ route('admin.contacts.delete', $contact->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('هل أنت متأكد من حذف هذه الرسالة؟');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">حذف</button>
        </form>
    </div>
</div>
@endsection







