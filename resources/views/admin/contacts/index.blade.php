@extends('admin.layout')

@section('title', 'طلبات التواصل')
@section('page-title', 'طلبات التواصل')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>قائمة طلبات التواصل</h3>
    </div>

    @if($contacts->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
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
                @foreach($contacts as $contact)
                    <tr style="{{ $contact->status === 'new' ? 'background: #fff3cd;' : '' }}">
                        <td>{{ $contact->id }}</td>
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
                            <div class="actions">
                                <a href="{{ route('admin.contacts.show', $contact->id) }}" class="btn btn-primary">عرض</a>
                                <form action="{{ route('admin.contacts.delete', $contact->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('هل أنت متأكد من حذف هذه الرسالة؟');">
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

        <div style="margin-top: 20px;">
            {{ $contacts->links() }}
        </div>
    @else
        <p style="text-align: center; color: #666; padding: 20px;">لا توجد طلبات تواصل حالياً</p>
    @endif
</div>
@endsection







