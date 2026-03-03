<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            // Добавляем user_id если нет
            if (!Schema::hasColumn('applications', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained()->onDelete('cascade');
            }

            // Добавляем room_id если нет
            if (!Schema::hasColumn('applications', 'room_id')) {
                $table->foreignId('room_id')->nullable()->after('user_id')->constrained()->onDelete('set null');
            }

            // Добавляем check_in если нет
            if (!Schema::hasColumn('applications', 'check_in')) {
                $table->date('check_in')->nullable()->after('count');
            }

            // Добавляем check_out если нет
            if (!Schema::hasColumn('applications', 'check_out')) {
                $table->date('check_out')->nullable()->after('check_in');
            }

            // Добавляем comment если нет
            if (!Schema::hasColumn('applications', 'comment')) {
                $table->text('comment')->nullable()->after('check_out');
            }

            // Добавляем status если нет
            if (!Schema::hasColumn('applications', 'status')) {
                $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending')->after('comment');
            }
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['room_id']);
            $table->dropColumn(['user_id', 'room_id', 'check_in', 'check_out', 'comment', 'status']);
        });
    }
};
