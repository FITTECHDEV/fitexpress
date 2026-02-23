<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dukqa_uploads', function (Blueprint $table) {
            $table->id();                           // auto-increment primary key
            $table->string('reference_id')->nullable();         // Dukqa's reference number
            $table->string('original_filename');
            $table->string('staged_path')->nullable();          // local temp path
            $table->string('azure_path')->nullable();           // final path in Azure
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size_bytes')->nullable();
            $table->string('status')->default('queued');        // queued, processing, success, failed
            $table->text('metadata')->nullable();               // JSON string or text
            $table->text('error_message')->nullable();          // if failed
            $table->timestamp('uploaded_at')->nullable();       // success time in Azure
            $table->timestamps();                       // created_at, updated_at

            // Indexes for faster queries
            $table->index('reference_id');
            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dukqa_uploads');
    }
};
