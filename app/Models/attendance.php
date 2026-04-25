<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class attendance extends Model
{
    use HasFactory;
    protected $table = 'attendances';

    protected $fillable = ['student_id','class_id','date','status','remarks',];

    public function student(){
        return $this->belongsTo(student::class,'student_id');
    }
    public function class(){
        return $this->belongsTo(classes::class,'class_id');
    }   
}
