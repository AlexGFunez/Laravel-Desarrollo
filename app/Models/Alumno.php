<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use function Laravel\Prompts\table;
use App\Models\Faculty;
use App\Models\Curso;


class Alumno extends Model
{
    /** @use HasFactory<\Database\Factories\AlumnoFactory> */
    use HasFactory;
    protected $fillable=['Nombre','Facultad','Correo','Telefono','Edad'];

    public function Profiless(){
    return $this->hasOne(Profiles::Class)
    ;}

    public function faculty(){
        return $this->belongsTo(Faculty::class)

    ;}

    public function cursos(){
        return $this->belongsToMany(Curso::class);
    }
}




