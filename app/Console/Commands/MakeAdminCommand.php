<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class MakeAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:make-admin {email? : The email of the user to mark as admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark an existing user as admin interactively';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = $this->argument('email') ?: $this->ask('Enter the user email to mark as admin');

        if (! $email) {
            $this->error('No email provided.');
            return 1;
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("User with email {$email} not found.");
            return 1;
        }

        $this->info("Found user: {$user->full_name} <{$user->email}>");

        if ($user->is_admin) {
            $this->comment('User is already an admin.');
            return 0;
        }

        if (! $this->confirm('Do you want to mark this user as admin?', true)) {
            $this->info('Aborted.');
            return 0;
        }

        $user->is_admin = true;
        $user->save();

        // Log confirmation
        Log::info('User marked as admin via artisan command', ['id' => $user->id, 'email' => $user->email]);

        $this->info("User {$user->email} is now an admin.");

        return 0;
    }
}
