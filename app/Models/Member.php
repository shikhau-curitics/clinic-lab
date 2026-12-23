<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    /** Columns that may be mass-assigned (like a whitelist for model binding). */
    protected $fillable = ['first_name', 'last_name'];
}
