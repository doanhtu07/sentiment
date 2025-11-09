<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->nullable()->constrained();

            $table->string('platform')->index();
            $table->string('platform_post_id')->nullable();
            $table->string('platform_link')->nullable();
            $table->string('platform_reply_link')->nullable();
            $table->string('username')->nullable();
            $table->string('name')->nullable();
            $table->text('title')->nullable();
            $table->text('content');
            $table->integer('sentiment')->nullable();
            $table->json('tags')->nullable();
            $table->decimal('latitude')->nullable();
            $table->decimal('longitude')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('status'); // new, analyzed, aggregated
            $table->timestamp('posted_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
