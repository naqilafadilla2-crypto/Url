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
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->index(); // Pemilik grup
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();

        });

            Schema::create('links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('group_id')->nullable()->constrained()->onDelete('set null');
            $table->string('short_code', 20)->unique(); // Index unik untuk MariaDB
            $table->text('long_url');
            $table->string('title')->nullable();
            $table->unsignedBigInteger('total_clicks')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

           Schema::create('analytics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('link_id')->constrained()->onDelete('cascade');
            $table->string('ip_address', 45)->nullable();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('device')->nullable(); // Mobile, Desktop, Tablet
            $table->string('browser')->nullable();
            $table->string('platform')->nullable(); // Windows, Android, iOS
            $table->text('referrer')->nullable(); // Asal klik (IG, FB, dll)
            $table->timestamp('clicked_at')->useCurrent();
        });
    }

    public function down(): void {
        Schema::dropIfExists('analytics');
        Schema::dropIfExists('links');
        Schema::dropIfExists('groups');
    }
};

