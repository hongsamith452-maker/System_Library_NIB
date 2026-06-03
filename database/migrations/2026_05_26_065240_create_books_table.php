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
       Schema::create('books', function (Blueprint $table) {
            $table->id();

            $table->string('title')->nullable();
            $table->string('author_name')->nullable();

            $table->decimal('price', 8, 2)->nullable();

            $table->text('description')->nullable();

            $table->unsignedInteger('quantity')->default(0);

            $table->string('book_img')->nullable();

            // PDF file path/name
            $table->string('book_file')->nullable();

            $table->string('author_img')->nullable();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};