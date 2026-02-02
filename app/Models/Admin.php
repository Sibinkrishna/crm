<?php

namespace App\Models;

// use App\Http\Middleware\Authenticate;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Authenticatable
{
    use HasFactory, HasRoles;
    protected $guard_name = 'admin';

    protected $fillable = [
        'name','username','password','email','is_active',
    ];
    protected $hidden = [
        'password',
    ];
    public function getRoleNameAttribute()
    {
        return $this->getRoleNames()->first();
    }

}
