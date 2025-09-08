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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title', 500);
            $table->text('description')->nullable();
            $table->string('original_filename');
            $table->string('stored_filename');
            $table->string('file_path', 1000);
            $table->unsignedBigInteger('file_size');
            $table->string('mime_type', 100);
            $table->string('file_extension', 10);
            
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('document_type_id')->constrained()->onDelete('cascade');
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('cascade');
            
            $table->enum('level', ['pusat', 'daerah']);
            $table->enum('status', ['active', 'inactive', 'archived'])->default('active');
            
            $table->unsignedInteger('download_count')->default(0);
            $table->boolean('is_featured')->default(false);
            
            $table->date('upload_date');
            $table->timestamps();
            
            $table->index(['title']);
            $table->index(['category_id']);
            $table->index(['level']);
            $table->index(['upload_date']);
            $table->index(['status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
