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
        Schema::table('books', function (Blueprint $table) {
            $table->string('cover_image')->nullable()->after('author');
            $table->integer('pages')->nullable()->after('cover_image');
            $table->string('category')->nullable()->after('pages');
            $table->string('location')->nullable()->after('category');
            $table->integer('available_copies')->default(1)->after('location');
            $table->integer('total_copies')->default(1)->after('available_copies');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['cover_image', 'pages', 'category', 'location', 'available_copies', 'total_copies']);
        });
    }
};
