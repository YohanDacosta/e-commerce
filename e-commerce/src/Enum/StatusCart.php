<?php

namespace App\Enum;

enum StatusCart: string 
{
    case ACTIVE = 'active';
    case COMPLETED = 'completed';
    case ABANDONED = 'abandoned';
}