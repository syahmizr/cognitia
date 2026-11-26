<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

/**
 * The controlled process for creating administrator accounts. Public registration
 * can never create an administrator.
 */
class CreateAdministrator extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cognitia:make-admin {email : Email address of the administrator} {--name= : Name for a new account}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a Cognitia administrator, or promote an existing account that is not linked to a child';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = Str::lower((string) $this->argument('email'));

        if (validator(['email' => $email], ['email' => ['required', 'email']])->fails()) {
            $this->error('Please provide a valid email address.');

            return self::FAILURE;
        }

        $user = User::query()->where('email', $email)->first();

        if ($user !== null) {
            if ($user->activeMemberships()->exists()) {
                $this->error('This account is linked to a child. Administrators cannot be linked to a child; use a separate account.');

                return self::FAILURE;
            }

            $user->forceFill(['is_admin' => true])->save();
            AuditLog::record('user.promoted_to_admin', $user);
            $this->info("{$email} is now an administrator.");

            return self::SUCCESS;
        }

        $password = (string) $this->secret('Password for the new administrator');

        $validator = validator(['password' => $password], ['password' => ['required', Password::defaults()]]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first('password'));

            return self::FAILURE;
        }

        $user = new User([
            'name' => (string) ($this->option('name') ?: 'Administrator'),
            'email' => $email,
            'password' => Hash::make($password),
        ]);
        $user->forceFill(['is_admin' => true, 'email_verified_at' => now()])->save();

        AuditLog::record('user.admin_created', $user);
        $this->info("Administrator {$email} created.");

        return self::SUCCESS;
    }
}
