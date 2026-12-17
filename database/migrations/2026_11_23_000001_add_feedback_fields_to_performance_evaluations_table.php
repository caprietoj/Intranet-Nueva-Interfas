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
        Schema::table('performance_evaluations', function (Blueprint $table) {
            $table->text('feedback_observations')->nullable()->after('supervisor_observations');
            $table->timestamp('feedback_completed_at')->nullable()->after('supervisor_evaluation_completed_at');
            $table->unsignedBigInteger('feedback_completed_by')->nullable()->after('feedback_completed_at');

            $table->foreign('feedback_completed_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('performance_evaluations', function (Blueprint $table) {
            $table->dropForeign(['feedback_completed_by']);
            $table->dropColumn(['feedback_observations', 'feedback_completed_at', 'feedback_completed_by']);
        });
    }
};
