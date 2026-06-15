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
        // Products table
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('code')->unique()->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Categories table
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('code')->unique()->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Billers table
        Schema::create('billers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('code')->unique()->nullable();
            $table->string('category')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Transaction Types table
        Schema::create('transaction_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('code')->unique()->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Add foreign keys to tickets table
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('product_id')->nullable()->after('product')->constrained()->nullOnDelete();
            $table->foreignId('category_id')->nullable()->after('category')->constrained()->nullOnDelete();
            $table->foreignId('biller_id')->nullable()->after('biller')->constrained()->nullOnDelete();
            $table->foreignId('transaction_type_id')->nullable()->after('transaction_type')->constrained()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['category_id']);
            $table->dropForeign(['biller_id']);
            $table->dropForeign(['transaction_type_id']);
            $table->dropColumn(['product_id', 'category_id', 'biller_id', 'transaction_type_id']);
        });

        Schema::dropIfExists('transaction_types');
        Schema::dropIfExists('billers');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('products');
    }
};
