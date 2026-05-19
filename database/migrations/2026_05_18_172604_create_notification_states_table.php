<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_states', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('notification_key');
            $table->string('notification_type', 50);
            $table->unsignedBigInteger('reference_id')->nullable();

            $table->timestamp('read_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'notification_key']);
            $table->index(['user_id', 'notification_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_states');
    }
};
