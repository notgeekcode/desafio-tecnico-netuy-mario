<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            //Relación con la tabla tickets
            //Si se borra el ticket se borran también los mensajes en cascada
            $table->foreignId('ticket_id')->constrained()->onDelete('cascade');

            $table->text('content'); //obligatorio
            $table->string('author'); //nombre de quien escribe
            $table->enum('author_type', ['customer', 'operator']);

            //Auditoria
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
