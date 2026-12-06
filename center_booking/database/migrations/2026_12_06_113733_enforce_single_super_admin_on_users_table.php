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
        if (! Schema::hasColumn('users', 'super_admin_slot')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedTinyInteger('super_admin_slot')
                    ->virtualAs("case when type = 'super_admin' then 1 else null end");
            });
        }

        Schema::table('users', function (Blueprint $table) {
            $table->unique('super_admin_slot');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['super_admin_slot']);
            $table->dropColumn('super_admin_slot');
        });
    }
};
