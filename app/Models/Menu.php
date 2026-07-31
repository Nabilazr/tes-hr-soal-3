<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';
    protected $primaryKey = 'MENU_ID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MENU_ID',
        'ID_LEVEL',
        'MENU_NAME',
        'MENU_LINK',
        'MENU_ICON',
        'PARENT_ID',
        'CREATE_BY',
        'CREATE_DATE',
        'DELETE_MARK',
        'UPDATE_BY',
        'UPDATE_DATE'
    ];

    public function level()
    {
        return $this->belongsTo(MenuLevel::class, 'ID_LEVEL', 'ID_LEVEL');
    }

    public function users()
    {
        return $this->hasMany(MenuUser::class, 'MENU_ID', 'MENU_ID');
    }
}