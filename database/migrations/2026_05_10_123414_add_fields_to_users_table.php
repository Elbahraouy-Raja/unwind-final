<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
    Schema::table('users', function (Blueprint $table) {
        $table->foreignId('university_id')->nullable()->constrained();
        $table->string('anonymous_token')->unique()->nullable();
        $table->integer('credits')->default(3);
        $table->enum('role', ['student', 'buddy', 'admin'])->default('student');
        $table->boolean('is_buddy')->default(false);
        $table->boolean('burnout_flagged')->default(false);
        $table->boolean('crisis_mode')->default(false);
        $table->enum('tier', ['seed', 'grounded', 'rooted'])->default('seed');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void {
  Schema::table('users', function (Blueprint $table) {
    $table->dropForeign(['university_id']);
    $table->dropColumn([
      'university_id', 'anonymous_token', 'credits',
      'role', 'is_buddy', 'burnout_flagged', 'crisis_mode', 'tier',
    ]);
  });
}
};
