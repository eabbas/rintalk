<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class parts extends Model{
    protected $fillable=[
        'partStep_id',
        'part',
        'status'
    ];
}
