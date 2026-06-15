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
        Schema::table('attachments', function (Blueprint $table) {
            // Add cloudinary_id column to store public_id
            $table->string('cloudinary_id')->nullable()->after('ticket_id');
            
            // Add url column for Cloudinary URL
            $table->string('url')->nullable()->after('cloudinary_id');
            
            // Make filename, path, mime_type, size nullable (for backward compatibility)
            $table->string('filename')->nullable()->change();
            $table->string('path')->nullable()->change();
            $table->string('mime_type')->nullable()->change();
            $table->unsignedBigInteger('size')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attachments', function (Blueprint $table) {
            $table->dropColumn(['cloudinary_id', 'url']);
            
            $table->string('filename')->nullable(false)->change();
            $table->string('path')->nullable(false)->change();
            $table->string('mime_type')->nullable(false)->change();
            $table->unsignedBigInteger('size')->nullable(false)->change();
        });
    }
};
