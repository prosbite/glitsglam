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
        Schema::table('draft_rentals', function (Blueprint $table) {
            $table->index('created_at', 'draft_rentals_created_at_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('draft_rentals', function (Blueprint $table) {
            $table->dropIndex('draft_rentals_created_at_index');
        });
    }
};
