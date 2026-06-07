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
    Schema::create('actions', function (Blueprint $table) {
        $table->id();
        $table->string('description');
        $table->string('mood_category')->default('any'); // anxious, exhausted, sad, any
        $table->string('source')->nullable(); // research source
        $table->integer('credit_reward')->default(1);
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actions');
    }
};
