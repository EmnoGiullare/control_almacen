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
        Schema::create('tbl_UnidadesMedida', function (Blueprint $table) {
            $table->id();
            $table->string('unidad_medida', 10)->unique();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::create('tbl_Marcas', function (Blueprint $table) {
            $table->id();
            $table->string('marca', 100)->unique();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::create('tbl_Modelos', function (Blueprint $table) {
            $table->id();
            $table->string('modelo', 100)->unique();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::create('tbl_NombreHerramientas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->unique();
            $table->text('descripcion');
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::create('tbl_Herramientas', function (Blueprint $table) {
            $table->id();
            $table->string('folio', 60)->unique();
            $table->text('notas');
            $table->boolean('nueva');
            $table->boolean('prestada');
            $table->float('medida', 8);
            $table->foreignId('nombre_id')->constrained('tbl_NombreHerramientas')->onDelete('cascade');
            $table->foreignId('unidad_id')->constrained('tbl_UnidadesMedida')->onDelete('cascade');
            $table->foreignId('marca_id')->constrained('tbl_Marcas')->onDelete('cascade');
            $table->foreignId('modelo_id')->constrained('tbl_Modelos')->onDelete('cascade');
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
        Schema::dropIfExists('tbl_UnidadesMedida');
        Schema::dropIfExists('tbl_Marcas');
        Schema::dropIfExists('tbl_Modelos');
        Schema::dropIfExists('tbl_Herramientas');
        Schema::dropIfExists('tbl_NombreHerramientas');
    }
};
