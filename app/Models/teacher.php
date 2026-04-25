<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class teacher extends Model
{
    use HasFactory;
    protected $table = 'teachers';
    protected $fillable = ['teacher_id','name','department_id','class_id','subject_id','phone_number','address'];

    public function assignments(){
        return $this->hasMany(Assignment::class,'teacher_id');
    }
    public function exam(){
        return $this->hasMany(Exam::class,'teacher_id');
    }
    public function department(){
        return $this->belongsTo(department::class,'department_id');
    }
    public function class(){
        return $this->belongsTo(classes::class,'class_id');
    }
    public function subjects(){
        return $this->belongsTo(subject::class,'subject_id');
    }

}
