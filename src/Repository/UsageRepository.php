<?php

namespace App\Repository;

use DateTimeImmutable;
use Doctrine\DBAL\Connection;

final readonly class UsageRepository
{
    public function __construct(private Connection $connection)
    {
    }

    public function recordPageView(): void
    {
        $this->connection->executeStatement(
            'INSERT INTO daily_usage (date_key, page_views) VALUES (?, 1)
             ON DUPLICATE KEY UPDATE page_views = page_views + 1',
            [date('Y-m-d')],
        );
    }

    public function recordSignIn(): void
    {
        $this->connection->executeStatement(
            'INSERT INTO daily_usage (date_key, sign_ins) VALUES (?, 1)
             ON DUPLICATE KEY UPDATE sign_ins = sign_ins + 1',
            [date('Y-m-d')],
        );
    }

    /** @return list<array{date_key: string, views: int, sign_ins: int, activations: int}> */
    public function dailyActivity(?DateTimeImmutable $start, DateTimeImmutable $today): array
    {
        return $this->connection->fetchAllAssociative(
            'SELECT date_key, page_views AS views, sign_ins, 0 AS activations
             FROM daily_usage WHERE date_key BETWEEN :start AND :today
             UNION ALL
             SELECT DATE(used_at), 0, 0, COUNT(DISTINCT user_id)
             FROM invitation WHERE used_at >= :start AND used_at < :tomorrow
             GROUP BY DATE(used_at)
             ORDER BY date_key',
            [
                'start' => $start?->format('Y-m-d') ?? '1000-01-01',
                'today' => $today->format('Y-m-d'),
                'tomorrow' => $today->modify('+1 day')->format('Y-m-d'),
            ],
        );
    }
}
