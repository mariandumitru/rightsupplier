<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class SupplierCategoryUser extends Pivot
{
    use HasFactory;

    protected $fillable = ['supplier_category_id', 'user_id'];
}
