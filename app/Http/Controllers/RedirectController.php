<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class RedirectController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, string $code)
    {
        // Находим ссылку
        $link = Link::where('short_code', $code)->firstOrFail();

        // данные для статистики
        $visitData = [
            'link_id'    => $link->id,
            'ip_address' => $request->ip(),
            'visited_at' => now()->toDateTimeString(),
        ];

        // Атомарно пушим JSON-строку в список Redis (ключ 'buffer:link_visits')
        Redis::rpush('buffer:link_visits', json_encode($visitData));

        // Сразу отдаем редирект пользователю
        return redirect()->away($link->original_url);
    }
}
