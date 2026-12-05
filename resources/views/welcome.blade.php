<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Document</title>
</head>
<body>
<nav class="navbar">
    <div class="navbar-inner">
        <a class="navbar-brand" href="/">Конференции.РФ</a>
        <ul class="nav-links">
            @auth
                <li><a href="{{ route('dashboard') }}">Личный кабинет</a></li>
                <li><a href="{{ route('booking.create') }}">Забронировать</a></li>
                @if(auth()->user()->login === 'Admin26')
                    <li><a href="{{ route('admin.index') }}" class="admin-link">Админ-панель</a></li>
                @endif
                <li>
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul style="margin-bottom: 0; padding-left: 20px;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit">Выйти</button>
                    </form>
                </li>
            @else
                <li><a href="{{ route('login') }}">Войти</a></li>
            @endauth
        </ul>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>
</body>
</html>
