<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $schemaManager = DB::getDoctrineSchemaManager();
        $indexes = $schemaManager->listTableIndexes('posts');

        $hasUniqueSlug = false;
        foreach ($indexes as $index) {
            if ($index->isUnique() && in_array('slug', $index->getColumns())) {
                $hasUniqueSlug = true;
                break;
            }
        }

        if (! $hasUniqueSlug) {
            Schema::table('posts', function (Blueprint $table) {
                $table->unique('slug');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropUnique(['slug']);
        });
    }
};
