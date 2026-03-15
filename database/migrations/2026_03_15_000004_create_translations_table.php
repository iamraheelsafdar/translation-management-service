<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('translation_key_id')->constrained()->cascadeOnDelete();
            $table->foreignId('locale_id')->constrained()->cascadeOnDelete();
            $table->text('content');
            $table->timestamps();

            $table->unique(['translation_key_id', 'locale_id']);
            $table->index(['locale_id', 'updated_at']);
            $table->index('updated_at');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE translations ADD FULLTEXT fulltext_content (content)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('translations');
    }
};
