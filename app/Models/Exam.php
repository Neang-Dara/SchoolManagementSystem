<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;
    protected $table = 'exams';
    protected $fillable = ['title','class_id','subject_id','teacher_id','date'];

    public function class(){
        return $this->belongsTo(classes::class,'class_id');
    }   
    public function subject(){
        return $this->belongsTo(subject::class,'subject_id');
    } 
    public function teacher(){
        return $this->belongsTo(teacher::class,'teacher_id');
    } 
    public function result(){
        return $this->hasMany(result::class, 'exam_id');
    }       
}
