<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('photos', function (Blueprint $table) {
            // Pagina's waar de foto in een eigen fotorij staat (zie config site.photo_pages).
            $table->json('pages')->nullable();
        });
        Schema::table('inquiries', function (Blueprint $table) {
            // 'aanvraag' (contactformulier) of 'kennismaking'.
            $table->string('type')->default('aanvraag');
            $table->string('meet_how')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('photos', fn (Blueprint $t) => $t->dropColumn('pages'));
        Schema::table('inquiries', fn (Blueprint $t) => $t->dropColumn(['type', 'meet_how']));
    }
};
