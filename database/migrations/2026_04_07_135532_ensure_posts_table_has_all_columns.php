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
            if (!Schema::hasColumn('posts', 'featured_image')) {
                $table->string('featured_image')->nullable();
            }
            if (!Schema::hasColumn('posts', 'views_count')) {
                $table->integer('views_count')->default(0);
            }
            if (!Schema::hasColumn('posts', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            }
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
            $columns_to_drop = [];
            if (Schema::hasColumn('posts', 'featured_image')) {
                $columns_to_drop[] = 'featured_image';
            }
            if (Schema::hasColumn('posts', 'views_count')) {
                $columns_to_drop[] = 'views_count';
            }
            if (Schema::hasColumn('posts', 'user_id')) {
                if (Schema::hasForeignKey('posts', 'posts_user_id_foreign')) {
                    $table->dropForeign(['user_id']);
                }
                $columns_to_drop[] = 'user_id';
            }
            if (!empty($columns_to_drop)) {
                $table->dropColumn($columns_to_drop);
            }
        });
    }
};
