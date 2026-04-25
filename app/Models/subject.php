<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class subject extends Model
{
    use HasFactory;
    protected $table = 'subjects';
    protected $fillable = ['name'];
    
    public function assignments(){
        return $this->hasMany(Assignment::class,'subject_id');
    }
    public function exam(){
        return $this->hasMany(Exam::class,'subject_id');
    }
    public function lesson(){
        return $this->hasMany(lessons::class,'subject_id');
    }
    public function teacher(){
        return $this->hasMany(teacher::class,'subject_id');
    }  
}
