<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('title');
            $table->text('author')->nullable();
            $table->text('description')->nullable();
            $table->string('isbn')->nullable();
            $table->text('cover_url')->nullable();
            $table->unsignedInteger('page_count')->nullable();
            $table->string('published_date')->nullable();
            $table->string('google_books_id')->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};