<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminInvoice extends Model
{
    protected $fillable = [
        'doc_type', //Oblio factura, chitanta, etc.
        'series',
        'number',
    ];
}
