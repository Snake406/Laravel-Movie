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
        Schema::table('producers', function (Blueprint $table) {
            $table->string('email');
            $table->foreignId('production_company_id')->constrained('production_companies');
        });
        Schema::table('directors', function (Blueprint $table) {
            $table->string('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('producers', function (Blueprint $table) {
            $table->dropColumn('email');
            $table->dropColumn('production_company_id');
        });
        Schema::table('directors', function (Blueprint $table) {
            $table->dropColumn('email');
        });
    }
};
