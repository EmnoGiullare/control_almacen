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
        Schema::create('tbl_TiposConsumible', function (Blueprint $table) {
            $table->id();
            $table->string('tipo', 60)->unique();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::create('tbl_Consumible', function (Blueprint $table) {
            $table->id();
            $table->string('folio', 60)->unique();
            $table->string('nombre', 60);
            $table->text('descripcion');
            $table->integer('cantidad');
            $table->foreignId('tipo_id')->constrained('tbl_TiposConsumible', "id")->onDelete('cascade');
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
        Schema::dropIfExists('tbl_TiposConsumible');
        Schema::dropIfExists('tbl_Consumible');
    }
};
