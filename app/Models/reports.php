<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class reports extends Model
{
    use HasFactory;
    protected $table = 'reports';
    protected $fillable = ['reporter_name','reporter_role','subject','content','status','priority'];
}
