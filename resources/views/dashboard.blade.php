@extends('welcome')
@section('content')
    <h1>Личный кабинет</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <h2>Мои заявки</h2>
    <table class="table">
        <thead>
        <tr>
            <th>Помещение</th>
            <th>Дата</th>
            <th>Оплата</th>
            <th>Статус</th>
        </tr>
        </thead>
        <tbody>
        @forelse($bookings as $b)
            <tr>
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
            </tr>
        @empty
            <tr><td colspan="4">У вас пока нет заявок</td></tr>
        @endforelse
        </tbody>
    </table>

    <h2>Оставить отзыв</h2>
    <div class="card" style="max-width: 100%;">
        <form action="{{ route('review.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="text">Ваш отзыв об услуге</label>
                <textarea id="text" name="text" class="form-control" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Отправить отзыв</button>
        </form>
    </div>

    <h2 style="margin-top: 32px;">Мои отзывы</h2>
    <ul class="list-group">
        @forelse($reviews as $r)
            <li class="list-group-item">
                {{ $r->text }}
                <small class="text-small" style="float: right;">{{ $r->created_at->format('d.m.Y') }}</small>
            </li>
        @empty
            <li class="list-group-item">Отзывов пока нет</li>
        @endforelse
    </ul>
@endsection
