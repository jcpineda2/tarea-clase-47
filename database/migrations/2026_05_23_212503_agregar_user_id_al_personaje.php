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
        Schema::table("personajes", function (Blueprint $tabla) {
            $tabla->integer("user_id")->alfter("descripcion")->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table("personajes", function (Blueprint $tabla) {
            $tabla->dropColumn("user_id");
        });
    }
};
