<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Text extends Model
{
protected $fillable=['text' , 'book' , 'season' , 'lesson' , 'paragraph'];

public function sentences(){

    return $this->hasMany(sentence::class , 'text_id');
    
    }
}
