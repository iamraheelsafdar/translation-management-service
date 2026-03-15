<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('error_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('request_id')->nullable()->constrained('request_logs')->nullOnDelete();
            $table->text('message')->nullable();
            $table->longText('trace')->nullable();
            $table->text('file')->nullable();
            $table->string('line')->nullable();
            $table->string('code')->nullable();
            $table->text('url')->nullable();
            $table->json('input')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('error_logs');
    }
};
