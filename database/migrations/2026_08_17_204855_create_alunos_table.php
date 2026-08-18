<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alunos', function (Blueprint $table) {
            $table->id();

            $table->string('nome', 150);
            $table->date('data_nascimento')->nullable();
            $table->string('email', 150)->unique();
            $table->string('senha');

            $table->string('serie', 30)->nullable();
            $table->string('escola', 150)->nullable();

            $table->unsignedBigInteger('id_responsavel');

            $table->timestamps();

            $table->foreign('id_responsavel')
                ->references('id')
                ->on('responsaveis')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alunos');
    }
};