<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'USER';
    protected $primaryKey = 'ID_USER';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'ID_USER',
        'NAMA_USER',
        'USERNAME',
        'PASSWORD',
        'EMAIL',
        'NO_HP',
        'WA',
        'PIN',
        'ID_JENIS_USER',
        'STATUS_USER',
        'DELETE_MARK',
        'CREATE_BY',
        'CREATE_DATE',
        'UPDATE_BY',
        'UPDATE_DATE'
    ];

    protected $hidden = ['PASSWORD'];

    public function getAuthPassword()
    {
        return $this->PASSWORD;
    }
    protected function casts(): array
    {
    return [
        'PASSWORD' => 'hashed',
    ];
}

    public function menuUsers()
    {
        return $this->hasMany(MenuUser::class, 'ID_USER', 'ID_USER');
    }

    public function activities()
    {
        return $this->hasMany(UserActivity::class, 'ID_USER', 'ID_USER');
    }

    public function photo()
    {
        return $this->hasOne(UserFoto::class, 'ID_USER', 'ID_USER');
    }

    public function errors()
    {
        return $this->hasMany(ErrorApplication::class, 'ID_USER', 'ID_USER');
    }
}