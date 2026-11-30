<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table): void {
            $table->index(['coach_id', 'date', 'id'], 'attendances_coach_date_id_index');
        });

        Schema::table('coach_training_schedule', function (Blueprint $table): void {
            $table->index(['coach_id', 'training_schedule_id'], 'coach_schedule_pair_index');
        });

        Schema::table('member_schedules', function (Blueprint $table): void {
            $table->index(['coach_id', 'training_schedule_id'], 'member_schedule_coach_slot_index');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table): void {
            $table->dropIndex('attendances_coach_date_id_index');
        });

        Schema::table('coach_training_schedule', function (Blueprint $table): void {
            $table->dropIndex('coach_schedule_pair_index');
        });

        Schema::table('member_schedules', function (Blueprint $table): void {
            $table->dropIndex('member_schedule_coach_slot_index');
        });
    }
};
