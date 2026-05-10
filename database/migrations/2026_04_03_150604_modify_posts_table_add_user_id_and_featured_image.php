<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('posts', function (Blueprint $table) {
            // Supprimer auteur
            if (Schema::hasColumn('posts', 'auteur')) {
                $table->dropColumn('auteur');
            }
            
            // Ajouter les nouvelles colonnes
            $table->string('featured_image')->nullable();
            $table->integer('views_count')->default(0);
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['user_id']);
            $table->dropColumn(['featured_image', 'views_count', 'user_id']);
            $table->string('auteur');
        });
    }
};
