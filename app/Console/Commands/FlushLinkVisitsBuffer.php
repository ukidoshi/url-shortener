<?php

namespace App\Console\Commands;

use App\Models\Link;
use App\Models\LinkVisit;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

#[Signature('buffer:flush-visits')]
#[Description('Переносит накопленную статистику кликов из Redis в MySQL')]
class FlushLinkVisitsBuffer extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $redisKey = 'buffer:link_visits';
        $queueLength = Redis::llen($redisKey);

        if ($queueLength === 0) {
            // буффер пуст. выход ----->
            return 0;
        }

        // Ограничиваем порцию данных за раз
        $chunkSize = min($queueLength, 2000);

        $visits = [];
        $clicksPerLink = [];

        // Атомарно забираем порцию логов из Redis
        for ($i = 0; $i < $chunkSize; $i++) {
            $jsonString = Redis::lpop($redisKey);
            if (!$jsonString) {
                break;
            }

            $data = json_decode($jsonString, true);
            if ($data) {
                $visits[] = [
                    'link_id'    => $data['link_id'],
                    'ip_address' => $data['ip_address'],
                    'visited_at' => $data['visited_at'],
                ];

                // Аккумулируем счетчик кликов для обновления таблицы links
                $clicksPerLink[$data['link_id']] = ($clicksPerLink[$data['link_id']] ?? 0) + 1;
            }
        }

        if (empty($visits)) {
            return 0;
        }

        DB::transaction(function () use ($visits, $clicksPerLink) {
            // 1. Bulk Insert: вставляем тысячи записей одним SQL-запросом
            LinkVisit::insert($visits);

            // 2. Обновляем счетчики кликов в таблице links
            foreach ($clicksPerLink as $linkId => $count) {
                Link::where('id', $linkId)->increment('clicks_count', $count);
            }
        });

        $this->info("Успешно импортировано логов: {$chunkSize}.");
        return 0;
    }
}
