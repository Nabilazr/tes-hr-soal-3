<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserActivity extends Model
{
    protected $table = 'USER_ACTIVITY';
    protected $primaryKey = 'NO_ACTIVITY';
    public $timestamps = false;

    protected $fillable = [
        'ID_USER',
        'DISKRIPSI',
        'STATUS',
        'MENU_ID',
        'DELETE_MARK',
        'CREATE_BY',
        'CREATE_DATE'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'ID_USER', 'ID_USER');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'MENU_ID', 'MENU_ID');
    }
}