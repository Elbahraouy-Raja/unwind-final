<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('amount');
            $table->string('reason')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'created_at']);
        });

        Schema::table('stories', function (Blueprint $table) {
            $table->timestamp('approved_at')->nullable()->after('is_approved');
        });

        Schema::table('user_actions', function (Blueprint $table) {
            $table->unique(['user_id', 'action_id'], 'user_actions_user_action_unique');
        });
    }

    public function down(): void
    {
        Schema::table('user_actions', function (Blueprint $table) {
            $table->dropUnique('user_actions_user_action_unique');
        });

        Schema::table('stories', function (Blueprint $table) {
            $table->dropColumn('approved_at');
        });

        Schema::dropIfExists('credit_logs');
    }
};
