<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transaction extends Model{
    protected $fillable=[
        'user_id',
        'course_id',
        'isApproved',
        'isGeneralcourse',
        'image'
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function course(){
        return $this->belongsTo(course::class);
    }
}
