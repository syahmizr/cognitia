<?php

namespace App\Console\Commands;

use App\Actions\Users\DeleteAccount;
use App\Models\User;
use App\Support\Demo\DemoContentBuilder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Deletes and recreates every non-administrator demonstration account from a clean
 * slate. Ad-hoc testing through a live demonstration environment (adding a child,
 * answering a draft screening, sending extra invitations) leaves content that no
 * longer matches what a demonstration is meant to show; this command discards all of
 * it and rebuilds the same fictional families DemoSeeder creates on a fresh install.
 *
 * The administrator account and the knowledge base (instruments, rule sets,
 * observation prompts) are never touched. Intended for demonstration environments only.
 */
class ResetDemoContent extends Command
{
    /**
     * The demonstration accounts this command owns. admin@cognitia.test is deliberately
     * excluded: it holds no demonstration content, only the knowledge base.
     *
     * @var list<string>
     */
    private const MANAGED_EMAILS = [
        'parent@cognitia.test',
        'educator@cognitia.test',
        'caregiver@cognitia.test',
        'observer@cognitia.test',
        'newparent@cognitia.test',
        'aqparent@cognitia.test',
        'twins@cognitia.test',
    ];

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cognitia:reset-demo-content
        {--force : Skip the production confirmation prompt}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete and recreate every non-admin demonstration account with clean content';

    /**
     * Execute the console command.
     */
    public function handle(DeleteAccount $deleteAccount, DemoContentBuilder $builder): int
    {
        if (app()->isProduction() && ! $this->option('force')
            && ! $this->confirm('This deletes and recreates every non-admin demonstration account. Continue?', true)) {
            return self::FAILURE;
        }

        foreach (self::MANAGED_EMAILS as $email) {
            $user = User::query()->where('email', $email)->first();

            if ($user === null) {
                continue;
            }

            $deleteAccount->handle($user);
            $this->line("  Removed    {$email}");
        }

        DB::transaction(fn () => $builder->buildAdamFamily());
        $this->line('  Rebuilt    Adam\'s family (parent, educator, caregiver, observer, new parent)');

        DB::transaction(fn () => $builder->buildAqParentFamily());
        $this->line('  Rebuilt    aqparent@cognitia.test (AQ-Child)');

        DB::transaction(fn () => $builder->buildTwinsFamily());
        $this->line('  Rebuilt    twins@cognitia.test (two children)');

        $this->newLine();
        $this->info('Demonstration accounts rebuilt.');

        return self::SUCCESS;
    }
}
