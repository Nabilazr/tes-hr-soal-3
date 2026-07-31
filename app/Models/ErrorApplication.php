<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ErrorApplication extends Model
{
    protected $table = 'T_ERROR_APPLICATION';
    protected $primaryKey = 'ERROR_ID';
    public $timestamps = false;

    protected $fillable = [
        'ID_USER',
        'ERROR_DATE',
        'MODULE',
        'CONTROLLER',
        'FUNCTION',
        'ERROR_LINE',
        'ERROR_MESSAGE',
        'STATUS',
        'PARAM',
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
}