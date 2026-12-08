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
    Schema::table('mentoring_sessions', function (Blueprint $table) {
        $table->enum('meeting_type', ['offline', 'online'])
              ->default('offline')
              ->after('location');
    });
}

public function down(): void
{
    Schema::table('mentoring_sessions', function (Blueprint $table) {
        $table->dropColumn('meeting_type');
    });
}
};
