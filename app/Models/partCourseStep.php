<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class partCourseStep extends Model{
    protected $fillable=[
        'title',
        'description',
        'status',
        'step_id'
    ];
    public function part(){
        return $this->hasMany(parts::class , 'partStep_id');
    }
}
