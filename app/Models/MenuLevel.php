<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuLevel extends Model
{
    protected $table = 'MENU_LEVEL';
    protected $primaryKey = 'ID_LEVEL';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'ID_LEVEL',
        'LEVEL'
    ];

    public function menus()
    {
        return $this->hasMany(Menu::class, 'ID_LEVEL', 'ID_LEVEL');
    }
}