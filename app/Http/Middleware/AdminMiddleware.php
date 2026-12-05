<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Проверка: является ли пользователь администратором.
     * Если нет — возвращаем ошибку 403.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Проверяем, что пользователь авторизован И его логин — Admin26
        if (!auth()->check() || auth()->user()->login !== 'Admin26') {
            abort(403, 'Доступ запрещён. Требуются права администратора.');
        }

        return $next($request);
    }
}
