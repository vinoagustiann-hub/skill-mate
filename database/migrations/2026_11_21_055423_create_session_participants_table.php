
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('mentoring_sessions');
            $table->foreignId('student_id')->constrained('users');
            $table->dateTime('registered_at');
            $table->dateTime('attended_at')->nullable();
            $table->enum('attendance_status', [
                'registered',
                'present',
                'absent'
            ])->default('registered');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_participants');
    }
};
