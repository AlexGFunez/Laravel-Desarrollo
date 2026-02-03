<?php

namespace App\Models;
use App\Models\Alumno;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    /** @use HasFactory<\Database\Factories\ProfileFactory> */
    use HasFactory;

    protected $fillable=['birth_date','Address'];
    
    public function profiles(){
    return $this->belongsTo(Alumno::class);

    
}

}


