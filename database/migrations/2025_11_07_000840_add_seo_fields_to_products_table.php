<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('meta_title')->nullable()->after('care_instructions');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->string('keywords')->nullable()->after('meta_description');

            $table->boolean('featured')->default(false)->after('keywords');
            $table->boolean('visible')->default(true)->after('featured');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['meta_title', 'meta_description', 'keywords', 'featured', 'visible']);
        });
    }
};
