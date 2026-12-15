<?php

namespace App\Enum;

enum DashboardMetric: string
{
    case VIEWS = 'views';
    case SIGN_INS = 'sign_ins';
    case ACTIVATIONS = 'activations';
}
