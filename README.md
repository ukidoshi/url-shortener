<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# Url Shortener

## Usage
```bash
cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate:fresh --seed

((установиьт пакеты в композере))
```

В отдельной сессии(для фон. задач):
```bash
sail artisan schedule:work
```

## Stack

- Laravel 13 + Redis
- Filament v3
- PHP 8.5
- Docker (via Sail)

Используются крон команды(раз в минуту)

## Функционал

регистрация и логин

Пользователь загружает свою ссылку и бэк формирует укороченную ссылку.

Пользователь может удалить укороченную ссылку.

Пользователь может добавить название для своей укороченной ссылки.

Пользователь может найти по поиску в панели нужную укороченную ссылку.

Пользователь может просматривать статистику переходов по ссылке.

## Зачем Redis и как собираются логи по переходам на короткие ссылки:

Чтобы зафиксировать хит по ссылке - бэкенд буфферизирует все данные по переходу в Redis(ID ссылки, IP, время) в виде JSON-строки через `RPUSH`.

Через некоторое время крон забирает все накопленные за это время записи из Redis(пачкой по 2000 шт) и сохраняет их в бд одним массивным запросом (Bulk Insert).

**Плюсы**: бд вообще не напрягается, редирект происходит со скоростью работы кэша -> пользователи будут перенаправляться за считанные миллисекунды.

**Минусы**: Статистика в Filament будет обновляться не сразу, а раз в минуту.

код обработки хитов прописан в `app/Console/Commands/FlushLinkVisitsBuffer.php`

## Что улучшил бы, с большим кол-вом времени

Явный bottleneck:
```php
DB::transaction(function () use ($visits, $clicksPerLink) {
    // 1. Bulk Insert: вставляем тысячи записей одним SQL-запросом
    LinkVisit::insert($visits);

    // 2. Обновляем счетчики кликов в таблице links
    foreach ($clicksPerLink as $linkId => $count) {
        Link::where('id', $linkId)->increment('clicks_count', $count);
    }
});
```
Считчик кликов по ссылке создает один запрос в бд на одну ссылку. Навреное, можно обойтись одним большим запросом

## Видеокаст работы сервиса:

https://disk.yandex.ru/i/W-rzsT2m02v3sw

https://disk.yandex.ru/i/W-rzsT2m02v3sw

https://disk.yandex.ru/i/W-rzsT2m02v3sw

### Скрины:
![screen1.png](screen1.png)![screen2.png](screen2.png)![screen3.png](screen3.png)![screen4.png](screen4.png)
