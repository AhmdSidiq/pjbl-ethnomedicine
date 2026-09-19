<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluation_submissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('evaluation_type');

            $table->text('file_url');

            $table->timestamps();

            $table->unique(
                ['user_id', 'evaluation_type'],
                'evaluation_user_type_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_submissions');
    }
};