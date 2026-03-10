<?php

namespace App\Models;

use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Traits\CreatedUpdatedBy;
use App\Traits\CreatedCaId;
use Laravel\Passport\HasApiTokens;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;


class UserInstitute extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, SoftDeletes,  Notifiable;
    use SoftDeletes, Notifiable, HasFactory;
    use CreatedCaId;
    use CreatedUpdatedBy;


    public $table = 'user_institutes';

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
        'created_by',
        'updated_by',
    ];

    public const LOGIN_ALLOWED_RADIO = [
        '0' => 'No',
        '1' => 'Yes',
        '2' => 'Restricted',
    ];

    public const ROLE_TYPE_SELECT = [
        'super_user' => 'Super User',
        'admin'     => 'Admin',
        'nctb'     => 'NTCB',
        'zila'     => 'Zila',
        'institute'     => 'Institute',
    ];

    protected $fillable = [
        'caid',
        'name',
        'phone_no',
        'email',
        'board_id',
        'zila_id',
        'upazila_id',
        'is_sms_send',
        'role',
        'sequential',
        'year',
        'password',
        'password_changed_at',
        'pin',
        'pin_expire_at',
        'login_allowed',
        'user_type_id',
        'rec_status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function permission_access_modules()
    {
        return $this->belongsToMany(UserPermissionAccessModule::class);
    }

    public function user_type()
    {
        return $this->belongsTo(UserType::class);
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}

