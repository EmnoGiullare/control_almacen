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
        Schema::create('tbl_Peticiones', function (Blueprint $table) {
            $table->id();
            $table->string('num_peticion', 60)->unique();
            $table->foreignId('autorizo_id')->constrained('tbl_Empleados', "id")->onDelete('cascade')->nullable();
            $table->foreignId('atendio_id')->constrained('tbl_Empleados', "id")->onDelete('cascade')->nullable();
            $table->foreignId('recibio_id')->constrained('tbl_Empleados', "id")->onDelete('cascade')->nullable();
            $table->foreignId('creo_id')->constrained('tbl_Empleados', "id")->onDelete('cascade');
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::create('tbl_Salidas', function (Blueprint $table) {
            $table->id();
            $table->integer('cantidad');
            $table->text('notas');
            $table->foreignId('peticion_id')->constrained('tbl_Peticiones', "id")->onDelete('cascade');
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::create('tbl_RelacionSalidaConsumible', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peticion_id')->constrained('tbl_Peticiones', "id")->onDelete('cascade');
            $table->foreignId('salida_id')->constrained('tbl_Salidas', "id")->onDelete('cascade');
            $table->foreignId('consumible_id')->constrained('tbl_Consumible', "id")->onDelete('cascade');
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::create('tbl_RelacionSalidaHerramientas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peticion_id')->constrained('tbl_Peticiones', "id")->onDelete('cascade');
            $table->foreignId('salida_id')->constrained('tbl_Salidas', "id")->onDelete('cascade');
            $table->foreignId('herramienta_id')->constrained('tbl_Herramientas', "id")->onDelete('cascade');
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
        Schema::dropIfExists('tbl_Peticiones');
        Schema::dropIfExists('tbl_Salidas');
        Schema::dropIfExists('tbl_RelacionSalidaConsumible');
        Schema::dropIfExists('tbl_RelacionSalidaHerramientas');
    }
};
