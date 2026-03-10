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


class UserAccount extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, SoftDeletes,  Notifiable;
    use CreatedCaId;
    use CreatedUpdatedBy;

    public $table = 'user_accounts';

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
        'super_user'            => 'Super User',
        'admin'                 => 'Admin',
        'nctb'                  => 'NTCB',
        'zila'                  => 'Zila',
        'institute'             => 'Institute',
        'useo'                  => 'Upazilla Secondary Education Officer',
        'academic_supervisor'   => 'Academic Supervisor',
    ];

    protected $fillable = [
        'caid',
        'index_no',
        'name',
        'email',
        'phone_no',
        'pdsid',
        'suid',
        'eiin',
        'year',
        'class_id',
        'board_id',
        'division_id',
        'zila_id',
        'upazila_id',
        'country_id',
        'sequential',
        'password',
        'user_type_id',
        'pin',
        'otp_count',
        'otp_date',
        'pin_expire_at',
        'login_allowed',
        'password_changed_at',
        'role',
        'has_eiin',
        'is_sms_send',
        'is_foreign',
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

    public function institute()
    {
        return $this->belongsTo($this, 'eiin', 'eiin');
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user_accounts', 'user_account_id', 'role_id');
    }
}
