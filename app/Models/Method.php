<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Method extends Model
{
    public const TYPE_METHOD = 'method';
    public const TYPE_BAIT = 'bait';
    public const TYPE_LURE = 'lure';
    public const TYPE_FLY = 'fly';
}
