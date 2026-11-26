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
        Schema::table('EMPRESTIMOS', function (Blueprint $table) {
            $table->date('EMPDTLIMITE')->nullable()->after('EMPDTEMPR');
            $table->boolean('renovado')->default(false)->after('EMPDTDEVOL'); //Adiconado a coluna renovado
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
      Schema::table('EMPRESTIMOS', function (Blueprint $table) {
            $table->dropColumn(['EMPDTLIMITE', 'renovado']);
        });
    }
};
