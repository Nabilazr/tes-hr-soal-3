<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserFoto extends Model
{
    protected $table = 'USER_FOTO';
    protected $primaryKey = 'NO_FOTO';
    public $timestamps = false;

    protected $fillable = [
        'ID_USER',
        'FOTO',
        'CREATE_BY',
        'CREATE_DATE',
        'DELETE_MARK',
        'UPDATE_BY',
        'UPDATE_DATE'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'ID_USER', 'ID_USER');
    }
}