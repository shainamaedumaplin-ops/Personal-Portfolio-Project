<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AssignPortfolioOwner extends Command
{
    protected $signature = 'portfolio:assign-owner {email : Email address of the existing account}';

    protected $description = 'Assign an existing account as the portfolio owner';

    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));
        $account = User::query()->where('email', $email)->first();

        if ($account === null) {
            $this->error('No existing account was found with that email address.');

            return self::FAILURE;
        }

        if (! $this->confirm("Assign owner access to {$account->email}? This will revoke it from other accounts.")) {
            return self::FAILURE;
        }

        $assigned = DB::transaction(function () use ($account): bool {
            $users = User::query()->orderBy('id')->lockForUpdate()->get();
            $owner = $users->firstWhere('id', $account->getKey());

            if ($owner === null) {
                return false;
            }

            foreach ($users as $user) {
                if ($user->isOwner() && $user->getKey() !== $owner->getKey()) {
                    $user->forceFill(['role' => 'public'])->save();
                }
            }

            $owner->forceFill(['role' => 'owner'])->save();

            return true;
        });

        if (! $assigned) {
            $this->error('The account no longer exists.');

            return self::FAILURE;
        }

        $this->info("Owner access assigned to {$email}.");

        return self::SUCCESS;
    }
}
