<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class result extends Model
{
    use HasFactory;
    protected $table = 'results';
    protected $fillable = ['description','scores','exam_id','student_id','date'];

    public function exam(){
        return $this->belongsTo(Exam::class,'exam_id');
    }
    public function student(){
        return $this->belongsTo(student::class,'student_id');
    }
}
