<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pesan extends Model
{
    use SoftDeletes;

    protected $fillable = [
    'subject',
    'nama',
    'email',
    'pesan',
    'status',
];


    protected $dates = ['deleted_at'];
}

