<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class lessons extends Model
{
    use HasFactory;
    protected $table = 'lessons';
    protected $fillable = ['name','subject_id'];
    public function subject(){
        return $this->belongsTo(subject::class,'subject_id');
    }
}
