<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_organizer')->default(true)->after('remember_token');
            $table->string('magic_link_token', 64)->nullable()->after('is_organizer');
            $table->timestamp('magic_link_expires_at')->nullable()->after('magic_link_token');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_organizer', 'magic_link_token', 'magic_link_expires_at']);
        });
    }
};
