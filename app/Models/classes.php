<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class classes extends Model
{
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = ['class','capcity','session_id',];

    public function assignments(){
        return $this->hasMany(Assignment::class,'class_id');
    }
    public function attendance(){
        return $this->hasMany(attendance::class,'class_id');
    }
    public function session(){
        return $this->belongsTo(sessions::class,'session_id');
    } 
    public function exam(){
        return $this->hasMany(Exam::class,'class_id');
    }  
    public function teacher(){
        return $this->hasMany(teacher::class,'class_id');
    }  
}
