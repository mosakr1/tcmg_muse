<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateAdmin extends Command
{
    protected $signature = 'tcmg:create-admin {email?} {--name=System Administrator} {--username=admin} {--password=} {--if-none : do nothing when an admin already exists}';

    protected $description = 'Create (or reset the password of) the admin login for TCMG';

    public function handle(): int
    {
        if ($this->option('if-none') && User::where('role', 'admin')->exists()) {
            return self::SUCCESS;
        }

        $email = $this->argument('email') ?: $this->ask('Login email');
        $password = $this->option('password') ?: $this->secret('Password (min 8 chars, letters and numbers)');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string) $password) < 8) {
            $this->error('Invalid email or password shorter than 8 characters.');

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->name = $user->name ?: $this->option('name');
        $user->username = $user->username ?: $this->option('username');
        $user->password = $password;
        $user->role = 'admin';
        $user->is_active = true;
        $user->country = $user->country ?: 'مصر';
        $user->save();
        $this->info("Admin saved: {$email}");

        return self::SUCCESS;
    }
}
