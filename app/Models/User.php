<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Optix\Media\HasMedia;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'gender', 'active', 'contact_number'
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

    public function isMayorsOfficeOfficer()
    {
        return $this->isRole(UserRole::MAYORS_OFFICE_OFFICER());
    }

    public function isBudgetAdmin()
    {
        return $this->isRole(UserRole::BUDGET_ADMIN());
    }

    public function isAccountingAdmin()
    {
        return $this->isRole(UserRole::BUDGET_ADMIN());
    }

    public function isTreasuryAdmin()
    {
        return $this->isRole(UserRole::TREASURY_ADMIN());
    }

    public function isMayorsOfficeAdmin()
    {
        return $this->isRole(UserRole::MAYORSOFFICE_ADMIN());
    }

    public function isEmployee()
    {
        return $this->isRole(UserRole::EMPLOYEE());
    }

    public function isContractor()
    {
        return $this->isRole(UserRole::CONTRACTOR());
    }

    public function registerMediaGroups()
    {
        $this->addMediaGroup('thumbnails')->performConversions('thumbnail');
    }

    public function images()
    {
        return $this->getMedia('images');
    }

    public function thumbnails()
    {
        return $this->getMedia('thumbnails');
    }

    public function profilePhoto()
    {
        return $this->getMedia('profile-photo');
    }

    public function boards()
    {
        return $this->belongsToMany(Board::class)->withTimestamps();
    }

    public function tasks()
    {
        return $this->belongsToMany(Task::class)->withTimestamps();
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function histories()
    {
        return $this->hasMany(History::class);
    }

    public function scopeSearchUsers($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('name', 'LIKE', '%' . $searchQuery . '%');
        });
    }

    public function appropriationAdjustmentTransactions()
    {
        return $this->hasMany(AppropriationAdjustmentTransaction::class);
    }

    public function accountingCards()
    {
        return $this->hasMany(Card::class, 'accounting_user_id');
    }

    public function treasuryCards()
    {
        return $this->hasMany(Card::class, 'treasury_user_id');
    }

    public function chartOfAccounts()
    {
        return $this->hasMany(ChartOfAccount::class);
    }
}
