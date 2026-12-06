<?php

namespace App\Console\Commands;

use App\Models\Admin;
use App\Models\Customer;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * php artisan wakata:set-password grace@wakatastationers.com 1234
 * php artisan wakata:set-password someone@example.com 1234 --customer
 *
 * Resets the password of an existing admin (or customer), or creates a super admin when the email is not there yet.
 * Handy when the seeder was skipped on the server or the .env seed password was mangled.
 */
class SetPassword extends Command
{
    protected $signature = 'wakata:set-password {email} {password} {--customer : Work on a customer instead of an admin}';

    protected $description = 'Create or reset an admin (or customer) password';

    public function handle(): int
    {
        $email = Str::lower(trim((string) $this->argument('email')));
        $password = (string) $this->argument('password');

        if ($password === '') {
            $this->error('The password cannot be empty.');

            return self::FAILURE;
        }

        if ($this->option('customer')) {
            $customer = Customer::where('email', $email)->first();
            if (! $customer) {
                $this->error("No customer with email {$email}.");

                return self::FAILURE;
            }
            $customer->forceFill(['password' => $password, 'status' => 'active'])->save();
            $this->info("Customer {$email}: password set.");

            return self::SUCCESS;
        }

        $admin = Admin::where('email', $email)->first();

        if ($admin) {
            $admin->forceFill(['password' => $password, 'status' => 'active', 'remember_token' => null])->save();
            $this->info("Admin {$email}: password set and account marked active.");
        } else {
            Admin::create(['name' => 'Super Admin', 'email' => $email, 'role' => 'super_admin', 'status' => 'active', 'password' => $password]);
            $this->info("Admin {$email} did not exist: created as super admin.");
        }

        return self::SUCCESS;
    }
}
