<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuUser extends Model
{
    protected $table = 'MENU_USER';
    protected $primaryKey = 'NO_SETTING';
    public $timestamps = false;

    protected $fillable = [
        'ID_USER',
        'MENU_ID',
        'CREATE_DATE',
        'CREATE_TIME',
        'DELETE_MARK',
        'UPDATE_BY',
        'UPDATE_DATE'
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