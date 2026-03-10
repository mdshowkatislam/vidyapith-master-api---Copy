<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'caid',
        'user_type_id',
        'type',
        'description',
        'created_at',
        'updated_at'
    ];

    public function createBy() {
        return $this->belongsTo(UserAccount::class, 'created_by', 'caid');
    }
}
