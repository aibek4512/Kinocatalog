<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->string('backdrop')->nullable();
            $table->unsignedSmallInteger('duration')->nullable();
            $table->string('country', 100)->nullable();
            $table->string('trailer_url', 2048)->nullable();
            $table->string('video_url', 2048)->nullable();
            $table->boolean('is_premium')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->dropColumn(['backdrop', 'duration', 'country', 'trailer_url', 'video_url', 'is_premium']);
        });
    }
};
