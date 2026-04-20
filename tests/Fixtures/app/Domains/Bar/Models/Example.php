<?php

namespace App\Domains\Bar\Models;

use Illuminate\Database\Eloquent\Model;

class Example extends Model
{
    protected $table = 'examples';

    protected $fillable = [
        'name',
    ];
}