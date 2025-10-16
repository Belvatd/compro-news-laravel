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
    Schema::create('news', function (Blueprint $table) {
      $table->id('id_news');
      $table->string('title');
      $table->string('slug')->unique();
      $table->text('excerpt')->nullable();
      $table->longText('content');
      $table->string('category');
      $table->string('featured_image')->nullable();
      $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
      $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
      $table->timestamp('published_at')->nullable();
      $table->timestamps();

      $table->index(['status', 'published_at']);
      $table->index(['category']);
      $table->index(['id_user']);
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('news');
  }
};
