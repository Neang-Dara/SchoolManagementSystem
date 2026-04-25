<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sessions extends Model
{
    use HasFactory;
    protected $table = 'sessions';
    protected $fillable = ['description'];

    public function class(){
        return $this->hasMany(classes::class,'session_id');
    }  
}
