<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Demo\DemoContentBuilder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Local demonstration data only (never run in production). Every account uses the
 * password "password". All names and observations are fictional.
 */
class DemoSeeder extends Seeder
{
    /**
     * Seed demonstration accounts, a child, observers, observations and one screening.
     */
    public function run(): void
    {
        if (User::query()->where('email', 'parent@cognitia.test')->exists()) {
            return;
        }

        DB::transaction(function (): void {
            $builder = app(DemoContentBuilder::class);
            $builder->createUser('System Administrator', 'admin@cognitia.test', admin: true);
            $builder->buildAdamFamily();
        });
    }
}
