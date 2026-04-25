<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use PDO;
use PhpParser\Node\Expr\FuncCall;

class Assignment extends Model
{
    use HasFactory;
    protected $table = 'assignments';
    protected $fillable = ['title','class_id','subject_id','teacher_id','file','date'];

    public function classes(){
        return $this->belongsTo(classes::class, 'class_id');
    }
    public function subjects(){
        return $this->belongsTo(subject::class,'subject_id');
    }
    public function teachers(){
        return $this->belongsTo(teacher::class,'teacher_id');
    }
}
