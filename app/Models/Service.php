<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    public const NAMES = [
        'Construction & Infrastructure' => ['Architectural Services', 'Plumbing Services', 'Electrical Services', 'Interior Design Services'],
        'Professional Services' => ['Accounting & Bookkeeping', 'Legal Services', 'Marketing & Advertising', 'HR & Staffing', 'IT & Software Services']
    ];
}
