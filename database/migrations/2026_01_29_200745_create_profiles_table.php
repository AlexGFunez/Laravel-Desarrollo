<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('Address');
            $table->Date('birth_date');
            
            // crear la ralcion con la tabla de estudiantes
            $table->foreignId('Alumno_id')->unique();

            // relacion con las claves foraneas
            $table->foreign('Alumno_id')->references('id')->on('Alumnos');
            //Nota:El orden de creacion de las tablas para sus migraciones 
            //Si importa

            //Tablas padres: Las que no tienen llaves foraneas 
            //Tablas Hijas: SI tienen una dependencia de otras tablas 
            // o que vamos a usar para relacionar dos tablas 
            

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
