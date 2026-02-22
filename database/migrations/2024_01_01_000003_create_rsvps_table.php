<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('first_name');
            $table->string('last_initial', 1);
            $table->string('email')->nullable();
            $table->enum('status', ['going', 'maybe', 'interested', 'not_going'])->default('going');
            $table->string('session_token', 64)->nullable();
            $table->string('login_token', 64)->nullable();
            $table->timestamp('login_token_expires_at')->nullable();
            $table->boolean('is_waitlisted')->default(false);
            $table->timestamp('waitlisted_at')->nullable();
            $table->timestamps();

            $table->index(['event_id', 'status']);
            $table->index('session_token');
            $table->index('email');
            $table->unique(['event_id', 'email'], 'unique_email_per_event');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rsvps');
    }
};
