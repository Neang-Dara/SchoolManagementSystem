<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    use HasFactory;
    protected $table = 'students';
    protected $fillable = ['student_id','name','department_id','phone_number','address'];
    public function attendance(){
        return $this->hasMany(attendance::class,'student_id');
    }
    public function result(){
        return $this->hasMany(result::class,'student_id');
    }
    public function department(){
        return $this->belongsTo(department::class,'department_id');
    }
}
