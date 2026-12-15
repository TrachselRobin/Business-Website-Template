<?php

namespace App\Enum;

enum InvitationFilter: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
}
