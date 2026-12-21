<?php

namespace Sensyn\LaravelOTelSupport\Tests\Support;

use Illuminate\Queue\Events\JobQueued;

/**
 * JobQueued のファクトリ。コンストラクタの 6 引数 ($connectionName, $queue, $id, $job, $payload, $delay) は
 * 全て必須なので、テストで使わない引数の既定値をここに寄せる。
 */
trait MakesQueueEvents
{
    /**
     * $queue は JobQueued::$queue にそのまま入る (= push の宛先引数。呼び出し側がキューを指定しなければ
     * 本番でも null)。job 自身が持つ宛先 ($job->queue) から導出しないのが重要: 導出すると producer が
     * 「イベントの宛先」と「job の宛先」のどちらを読んでいるのか判別できないテストになる。
     */
    private function jobQueued(
        string $connection,
        string $id,
        object|string $job,
        ?string $queue = null,
        string $payload = '{}',
    ): JobQueued {
        return new JobQueued($connection, $queue, $id, $job, $payload, null);
    }
}
