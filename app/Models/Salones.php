<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salones extends Model
{
    /** @use HasFactory<\Database\Factories\SalonesFactory> */
    use HasFactory;
    protected $fillable=['Nombre','Capacidad','Edificio'];
}
