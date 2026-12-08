<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class IssueApiToken extends Command
{
    protected $signature = 'api:token {email?} {--name=api-client}';

    protected $description = 'Issue a Sanctum personal access token for a user';

    public function handle(): int
    {
        $email = $this->argument('email') ?? 'admin@library.test';
        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("User {$email} not found.");

            return self::FAILURE;
        }

        $token = $user->createToken($this->option('name'))->plainTextToken;
        $this->info('Token: '.$token);

        return self::SUCCESS;
    }
}
