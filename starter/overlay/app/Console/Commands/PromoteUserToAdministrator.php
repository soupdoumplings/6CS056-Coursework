<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class PromoteUserToAdministrator extends Command
{
    protected $signature = 'aurea:make-admin {email : Email address of an existing user}';

    protected $description = 'Grant administrator access to an existing AUREA account';

    public function handle(): int
    {
        $user = User::query()->where('email', Str::lower(trim((string) $this->argument('email'))))->first();

        if (! $user) {
            $this->error('No account was found with that email.');

            return self::FAILURE;
        }

        if ($user->role === UserRole::Administrator->value) {
            $this->info('This account is already an administrator.');

            return self::SUCCESS;
        }

        if (! $this->confirm('Grant administrator access to '.$user->email.'?')) {
            $this->info('No changes made.');

            return self::SUCCESS;
        }

        $user->role = UserRole::Administrator->value;
        $user->save();
        $this->info('Administrator access granted.');

        return self::SUCCESS;
    }
}
