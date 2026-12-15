<?php

namespace App\Enum;

enum DashboardPeriod: string
{
    case WEEK = 'week';
    case YEAR = 'year';
    case ALL = 'all';
}
