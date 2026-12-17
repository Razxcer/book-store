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
        Schema::table('books', function (Blueprint $table) {
            $table->index('author_id');
            $table->index('price');
            $table->index('year');
            $table->index(['created_at', 'id']);
        });

        Schema::table('book_genre', function (Blueprint $table) {
            $table->index('genre_id');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->index(['book_id', 'created_at']);
            $table->index(['book_id', 'rating']);
        });

        Schema::table('review_votes', function (Blueprint $table) {
            $table->index('review_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropindex(['author_id']);
            $table->dropindex('price');
            $table->dropindex('year');
            $table->dropindex(['created_at', 'id']);
        });

        Schema::table('book_genre', function (Blueprint $table) {
            $table->dropindex('genre_id');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropindex(['book_id', 'created_at']);
            $table->dropindex(['book_id', 'rating']);
        });

        Schema::table('review_votes', function (Blueprint $table) {
            $table->dropindex('review_id');
        });
    }
};
