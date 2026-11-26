<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Lets one account be linked to several children (a parent of twins, or a teacher who is also a
 * parent). The old rule, one active membership per account, becomes one active membership per
 * account per child. No rows change: every existing row already satisfies the stricter old rule.
 * One primary parent per child (parent_child_profile_id) is kept.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('child_members', function (Blueprint $table) {
            $table->unsignedBigInteger('active_child_profile_id')
                ->nullable()
                ->storedAs("CASE WHEN status = 'active' THEN child_profile_id ELSE NULL END");

            $table->unique(['user_id', 'active_child_profile_id'], 'child_members_user_active_child_unique');
        });

        Schema::table('child_members', function (Blueprint $table) {
            $table->dropUnique(['active_user_id']);
            $table->dropColumn('active_user_id');
        });
    }

    /**
     * Reverse the migrations. Refused while any account is linked to more than one child, because
     * the old rule could not hold.
     */
    public function down(): void
    {
        $linkedToSeveral = DB::table('child_members')
            ->where('status', 'active')
            ->select('user_id')
            ->groupBy('user_id')
            ->havingRaw('count(*) > 1')
            ->exists();

        if ($linkedToSeveral) {
            throw new RuntimeException('Cannot roll back: some accounts are linked to more than one child.');
        }

        Schema::table('child_members', function (Blueprint $table) {
            $table->unsignedBigInteger('active_user_id')
                ->nullable()
                ->storedAs("CASE WHEN status = 'active' THEN user_id ELSE NULL END")
                ->unique();
        });

        Schema::table('child_members', function (Blueprint $table) {
            $table->dropUnique('child_members_user_active_child_unique');
            $table->dropColumn('active_child_profile_id');
        });
    }
};
