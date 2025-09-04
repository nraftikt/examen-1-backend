<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEstudiantesTable extends Migration
{
    public function up()
    {
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre', 100);
            $table->string('apellido', 100);
            $table->integer('ci');
            $table->integer('edad');
            $table->date('fecha_nacimiento'); 
            $table->boolean('estado')->default(true); 
            $table->string('email')->unique(); 
            $table->timestamps();
        });
    }
}