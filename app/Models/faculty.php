<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class faculty extends Model
{
    use HasFactory;
    protected $table = 'faculties';
    protected $fillable = ['name','head'];
    public function department(){
        return $this->hasMany(department::class,'faculty_id');
    }
}
