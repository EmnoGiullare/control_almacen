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
        Schema::create('tbl_Roles', function (Blueprint $table) {
            $table->id();
            $table->string('rol', 80)->unique();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::create('tbl_Departamentos', function (Blueprint $table) {
            $table->id();
            $table->string('departamento', 80)->unique();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::create('tbl_Turnos', function (Blueprint $table) {
            $table->id();
            $table->string('turno', 80)->unique();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::create('tbl_Empleados', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->foreignId('rol_id')->constrained('tbl_Roles', 'id')->onDelete('cascade');
            $table->foreignId('departamentos_id')->constrained('tbl_Departamentos', 'id')->onDelete('cascade');
            $table->foreignId('turno_id')->constrained('tbl_Turnos', 'id')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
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
        Schema::dropIfExists('tbl_Roles');
        Schema::dropIfExists('tbl_Departamentos');
        Schema::dropIfExists('tbl_Turnos');
        Schema::dropIfExists('tbl_Empleados');
    }
};
