<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddIndexesToUsersTable extends Migration
{
    public function up()
    {
        $existing = collect(DB::select("SHOW INDEX FROM `users`"))->pluck('Key_name')->unique()->all();

        Schema::table('users', function (Blueprint $table) use ($existing) {
            if (!in_array('users_created_at_index', $existing, true)) {
                $table->index('created_at', 'users_created_at_index');
            }
            if (!in_array('users_is_admin_index', $existing, true)) {
                $table->index('is_admin', 'users_is_admin_index');
            }
        });
    }

    public function down()
    {
        $existing = collect(DB::select("SHOW INDEX FROM `users`"))->pluck('Key_name')->unique()->all();

        Schema::table('users', function (Blueprint $table) use ($existing) {
            if (in_array('users_created_at_index', $existing, true)) {
                $table->dropIndex('users_created_at_index');
            }
            if (in_array('users_is_admin_index', $existing, true)) {
                $table->dropIndex('users_is_admin_index');
            }
        });
    }
}