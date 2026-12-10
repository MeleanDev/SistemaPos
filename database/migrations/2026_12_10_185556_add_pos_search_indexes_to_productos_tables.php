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
        Schema::table('productos', function (Blueprint $table) {
            $table->index(['empresa_id', 'estado', 'codigo_interno'], 'productos_emp_est_codigo_idx');
            $table->index(['empresa_id', 'estado', 'nombre'], 'productos_emp_est_nombre_idx');
        });

        Schema::table('producto_codigos_barra', function (Blueprint $table) {
            $table->index(['empresa_id', 'codigo_barra'], 'prod_cod_barra_emp_codigo_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropIndex('productos_emp_est_codigo_idx');
            $table->dropIndex('productos_emp_est_nombre_idx');
        });

        Schema::table('producto_codigos_barra', function (Blueprint $table) {
            $table->dropIndex('prod_cod_barra_emp_codigo_idx');
        });
    }
};
