<?php

namespace App\Service;

use App\Enum\DashboardMetric;
use App\Enum\DashboardPeriod;
use App\Repository\UsageRepository;
use App\Repository\UserRepository;
use DateTimeImmutable;

final readonly class DashboardService
{
    public function __construct(
        private UsageRepository $usage,
        private UserRepository $users,
    ) {
    }

    /** @return array<string, mixed> */
    public function overview(DashboardPeriod $period, DashboardMetric $metric): array
    {
        $today = new DateTimeImmutable('today');
        $start = match ($period) {
            DashboardPeriod::WEEK => $today->modify('-6 days'),
            DashboardPeriod::YEAR => $today->modify('first day of this month')->modify('-11 months'),
            DashboardPeriod::ALL => null,
        };
        $activity = $this->usage->dailyActivity($start, $today);
        $start ??= isset($activity[0]) ? new DateTimeImmutable($activity[0]['date_key']) : $today;
        [$format, $step, $label] = $this->chartInterval($period, $start, $today);

        $points = [];
        for ($date = $start; $date <= $today; $date = $date->modify($step)) {
            $points[$date->format($format)] = ['label' => $date->format($label), 'value' => 0];
        }

        $totals = array_fill_keys(array_column(DashboardMetric::cases(), 'value'), 0);
        foreach ($activity as $day) {
            $key = (new DateTimeImmutable($day['date_key']))->format($format);
            $points[$key]['value'] += $day[$metric->value];
            foreach ($totals as $name => $total) {
                $totals[$name] += $day[$name];
            }
        }

        $peak = max(array_column($points, 'value'));
        $tick = max(1, (int) ceil($peak / 4));

        return [
            'accounts' => $this->users->accountTotals(),
            'period' => $period->value,
            'periods' => DashboardPeriod::cases(),
            'metric' => $metric->value,
            'totals' => $totals,
            'points' => $points,
            'tick' => $tick,
            'start' => $start,
            'today' => $today,
        ];
    }

    /** @return array{string, string, string} Grouping key, calendar step and display label. */
    private function chartInterval(DashboardPeriod $period, DateTimeImmutable $start, DateTimeImmutable $today): array
    {
        if ($period === DashboardPeriod::WEEK || ($period === DashboardPeriod::ALL && $start >= $today->modify('-13 days'))) {
            return ['Y-m-d', '+1 day', 'd.m.'];
        }

        if ($period === DashboardPeriod::ALL && $start < $today->modify('first day of this month -23 months')) {
            return ['Y', 'first day of January next year', 'Y'];
        }

        return ['Y-m', 'first day of next month', 'm/y'];
    }
}
