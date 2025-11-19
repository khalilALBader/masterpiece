<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Only run this if the column doesn't exist already
        if (!Schema::hasColumn('products', 'category_id')) {
            Schema::table('products', function (Blueprint $table) {
                // Add category_id column if it doesn't exist
                $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            });
        }
        
        // If category_id exists but category_id doesn't, copy data from category_id to category_id
        if (Schema::hasColumn('products', 'category_id') && Schema::hasColumn('products', 'category_id')) {
            DB::statement('UPDATE products SET category_id = category_id WHERE category_id IS NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('products', 'category_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropForeign(['category_id']);
                $table->dropColumn('category_id');
            });
        }
    }
};