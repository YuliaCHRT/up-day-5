@extends('welcome')
@section('content')
    <h1>Оформление заявки</h1>
    <div class="card" style="max-width: 100%;">
        <form action="{{ route('booking.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="room_id">Выберите помещение</label>
                <select id="room_id" name="room_id" class="form-select" required>
                    <option value="">— Выберите —</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}">
                            {{ $room->title }} ({{ $room->type }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="event_date">Дата и время начала конференции</label>
                <input type="datetime-local" id="event_date" name="event_date" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="payment_method">Способ оплаты</label>
                <select id="payment_method" name="payment_method" class="form-select" required>
                    <option value="">— Выберите —</option>
                    <option value="card">Банковская карта</option>
                    <option value="cash">Наличные</option>
                    <option value="invoice">Безналичный расчёт (счёт)</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Отправить заявку</button>
        </form>
    </div>
@endsection
