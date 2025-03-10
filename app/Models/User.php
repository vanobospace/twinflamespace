<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'avatar',
        'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function favorites()
    {
        return $this->hasMany(Favorite::class, 'user_id', 'id');
    }

    public function role()
    {
        return $this->hasOneThrough(Role::class, RoleUser::class,
            'user_id', 'id', 'id', 'role_id');
    }

    public function thisRole()
    {
        return $this->hasMany(RoleUser::class, 'user_id', 'id');
    }

    public function hasRole($role)
    {
        return $this->role->name == $role;
    }

    public function isVanobospace()
    {
        return $this->role->id == 1 ? true : false;
    }

    public function isCustomer()
    {
        return $this->role->id == 1 ? false : true;
    }
}
