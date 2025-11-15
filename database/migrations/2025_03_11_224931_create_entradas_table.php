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
        Schema::create('tbl_Ordenes', function (Blueprint $table) {
            $table->id();
            $table->string('num_orden', 60)->unique();
            $table->foreignId('empleado_id')->constrained('tbl_Empleados', "id")->onDelete('cascade');
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::create('tbl_Entradas', function (Blueprint $table) {
            $table->id();
            $table->float('precio', 8);
            $table->float('iva', 8);
            $table->integer('cantidad');
            $table->text('notas');
            $table->foreignId('orden_id')->constrained('tbl_Ordenes', "id")->onDelete('cascade');
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });

        Schema::create('tbl_RelacionEntradaConsumible', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_id')->constrained('tbl_Ordenes', "id")->onDelete('cascade');
            $table->foreignId('entrada_id')->constrained('tbl_Entradas', "id")->onDelete('cascade');
            $table->foreignId('consumible_id')->constrained('tbl_Consumible', "id")->onDelete('cascade');
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::create('tbl_RelacionEntradaHerramientas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_id')->constrained('tbl_Ordenes', "id")->onDelete('cascade');
            $table->foreignId('entrada_id')->constrained('tbl_Entradas', "id")->onDelete('cascade');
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
        Schema::dropIfExists('tbl_Ordenes');
        Schema::dropIfExists('tbl_Entradas');
        Schema::dropIfExists('tbl_RelacionEntradaConsumible');
        Schema::dropIfExists('tbl_RelacionEntradaHerramientas');
    }
};
