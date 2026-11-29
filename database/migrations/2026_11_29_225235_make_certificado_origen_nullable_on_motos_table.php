<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('motos', function (Blueprint $table) {
            $table->string('certificado_origen', 100)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('motos')->whereNull('certificado_origen')->update(['certificado_origen' => '']);

        Schema::table('motos', function (Blueprint $table) {
            $table->string('certificado_origen', 100)->nullable(false)->change();
        });
    }
};
