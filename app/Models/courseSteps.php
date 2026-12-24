<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class courseSteps extends Model{
    protected $fillable=[
        'title',
        'img',
        'description',
        'step',
        'status',
        'course_id'
    ];
    public function partStep(){
        return $this->hasOne(partCourseStep::class , 'step_id');
    }
}
