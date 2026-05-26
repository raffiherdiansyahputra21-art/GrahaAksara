<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhyFeature extends Model
{
    protected $table = 'why_features';

    protected $fillable = [
        'title',
        'description',
        'image',
        'order',
    ];
}
