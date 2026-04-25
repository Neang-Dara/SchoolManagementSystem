<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class department extends Model
{
    use HasFactory;
    protected $table = 'departments';
    protected $fillable = ['head','name','faculty_id'];

    public function faculty(){
        return $this->belongsTo(faculty::class,'faculty_id');
    }
    public function student(){
        return $this->hasMany(student::class,'department_id');
    }  
    public function teacher(){
        return $this->hasMany(teacher::class,'department_id');
    }  
}
