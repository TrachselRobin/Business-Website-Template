<?php

namespace App\Enum;

enum ContentFieldType: string
{
    case TEXT = 'text';
    case TEXTAREA = 'textarea';
    case IMAGE = 'image';
    case NUMBER = 'number';
}
