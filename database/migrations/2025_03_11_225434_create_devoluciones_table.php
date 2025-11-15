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
        Schema::create('tbl_Devoluciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('autorizo_id')->constrained('tbl_Empleados', "id")->onDelete('cascade');
            $table->foreignId('atendio_id')->constrained('tbl_Empleados', "id")->onDelete('cascade');
            $table->foreignId('regreso_id')->constrained('tbl_Empleados', "id")->onDelete('cascade');
            $table->foreignId('peticion_id')->constrained('tbl_Peticiones', "id")->onDelete('cascade');
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        //
        Schema::create('tbl_DatosDevolucion', function (Blueprint $table) {
            $table->id();
            $table->text('notas');
            $table->foreignId('devolucion_id')->constrained('tbl_Devoluciones', "id")->onDelete('cascade');
            $table->foreignId('salida_id')->constrained('tbl_Salidas', "id")->onDelete('cascade');
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_Devoluciones');
        Schema::dropIfExists('tbl_DatosDevolucion');
    }
};
