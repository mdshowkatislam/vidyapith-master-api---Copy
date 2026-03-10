<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class LandingPageSlider extends Model
{
    use SoftDeletes,HasFactory;

    protected $fillable = [
        'title',
        'description',
        'url',
        'rec_status',
        'sort_order',
        'created_at',
        'updated_at',
    ];
}
