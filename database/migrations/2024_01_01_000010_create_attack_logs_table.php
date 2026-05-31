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
        Schema::create('attack_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('ip_address', 45)->nullable()->index();
            $table->text('user_agent')->nullable();
            $table->string('route')->nullable()->index();
            $table->string('method', 10);
            $table->longText('payload')->nullable();
            $table->text('detection_reason')->nullable();
            $table->json('detected_patterns')->nullable();
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('low')->index();
            $table->text('sql_error')->nullable();
            $table->boolean('is_successful')->default(false)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attack_logs');
    }
};
