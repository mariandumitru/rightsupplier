<?php

namespace App\Enums;

enum LeadStatus: string
{
    case Locked = 'locked';
    case Unlocked = 'unlocked';
}
