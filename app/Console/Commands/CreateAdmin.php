<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdmin extends Command
{
    protected $signature = 'merene:admin:create {email} {--reset-password : Replace the password for an existing account}';

    protected $description = 'Create or reset a Merene administrator account';

    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Provide a valid administrator email address.');

            return self::FAILURE;
        }

        $existing = User::query()->where('email', $email)->first();
        if ($existing && ! $this->option('reset-password')) {
            $this->error('That account already exists. Use --reset-password to change its password.');

            return self::FAILURE;
        }

        $password = $this->secret('Administrator password (at least 16 characters)');
        $confirmation = $this->secret('Confirm password');

        if (! is_string($password) || strlen($password) < 16 || strlen($password) > 72
            || ! hash_equals($password, (string) $confirmation)) {
            $this->error('The password must be 16 to 72 bytes long and both entries must match.');

            return self::FAILURE;
        }

        $user = $existing ?? new User();
        $user->name = 'Administrator';
        $user->email = $email;
        $user->password = Hash::make($password);
        $user->is_admin = true;
        $user->save();

        $this->info($existing ? 'Administrator password updated.' : 'Administrator account created.');

        return self::SUCCESS;
    }
}
