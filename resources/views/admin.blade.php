@extends('welcome')
@section('content')
    <h1>Панель администратора</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table">
        <thead>
        <tr>
            <th>Клиент</th>
            <th>Помещение</th>
            <th>Дата</th>
            <th>Оплата</th>
            <th>Статус</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @foreach($bookings as $b)
            <tr>
                <td>{{ $b->user->full_name }}</td>
                <td>{{ $b->room->title }}</td>
                <td>{{ date('d.m.Y H:i', strtotime($b->event_date)) }}</td>
                <td>{{ $b->payment_method }}</td>
                <td>
                    @if($b->status === 'Новая')
                        <span class="badge badge-new">{{ $b->status }}</span>
                    @elseif($b->status === 'Мероприятие назначено')
                        <span class="badge badge-assigned">{{ $b->status }}</span>
                    @else
                        <span class="badge badge-completed">{{ $b->status }}</span>
                    @endif
                </td>
                <td>
                    @if($b->status === 'Новая')
                        <form action="{{ route('admin.updateStatus', $b->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <input type="hidden" name="status" value="Мероприятие назначено">
                            <button type="submit" class="btn btn-sm btn-success">Назначить</button>
                        </form>
                    @elseif($b->status === 'Мероприятие назначено')
                        <form action="{{ route('admin.updateStatus', $b->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <input type="hidden" name="status" value="Мероприятие завершено">
                            <button type="submit" class="btn btn-sm btn-warning">Завершить</button>
                        </form>
                    @else
                        <small class="text-small">Завершено</small>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
