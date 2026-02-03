<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Alumno;

class Curso extends Model
{
    /** @use HasFactory<\Database\Factories\CursoFactory> */
    use HasFactory;
    protected $fillable=['Nombre_Curso','Codigo','Detalles'];

    public function alumnos(){
        return $this->belongsToMany(Alumno::class);
    }
}
