<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_views', function (Blueprint $table) {
            $table->id();
            $table->date('day');
            $table->string('path', 191);
            $table->string('referrer', 120)->nullable();
            $table->char('visitor', 16);
            $table->boolean('mobile')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->index(['day', 'visitor']);
            $table->index(['day', 'path']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views');
    }
};
