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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('title'); //obligatorio por defecto

            //Estados permitidos
            $table->enum('status', ['open', 'operator_reply', 'customer_reply', 'closed'])
                ->default('open');

            //Contenido que da origen al ticket
            $table->text('initial_message');

            //Auditoria
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
