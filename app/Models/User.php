<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Enums\UserRole;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The attributes that appends to returned entities.
     *
     * @var array
     */
    protected $appends = ['photo'];

    /**
     * The getter that return accessible URL for user photo.
     *
     * @var array
     */
    public function getPhotoUrlAttribute()
    {
        if ($this->foto !== null) {
            return url('media/user/' . $this->id . '/' . $this->foto);
        } else {
            return url('media-example/no-image.png');
        }
    }

      /**
     * Check if user has specified role.
     *
     * @param  UserRole $role
     * @return bool
     */
    public function isRole($role)
    {
        return $this->roles()->where('name', $role->value)->exists();
    }

    /**
     * The roles that belong to the user.
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    public function isRole($role)
    {
        return $this->roles()->where('name', $role->value)->exists();
    }

    public function isSuperAdmin()
    {
        return $this->isRole(UserRole::SUPER_ADMIN());
    }

    public function isBudgetOfficer()
    {
        return $this->isRole(UserRole::BUDGET_OFFICER());
    }

    public function isAccountingOfficer()
    {
        return $this->isRole(UserRole::ACCOUNTING_OFFICER());
    }

    public function isTreasuryOfficer()
    {
        return $this->isRole(UserRole::TREASURY_OFFICER());
    }

    public function isAdmin()
    {
        return $this->isRole(UserRole::ADMIN());
    }

    public function isEmployee()
    {
        return $this->isRole(UserRole::EMPLOYEE());
    }

    public function isContractor()
    {
        return $this->isRole(UserRole::CONTRACTOR());
    }
}
