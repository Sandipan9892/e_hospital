<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class CheckAdminPassword extends Command
{
    protected $signature = 'admin:check-password';
    protected $description = 'Verify admin password';

    public function handle()
    {
        $email = $this->ask('Admin email');
        $password = $this->secret('Password');

        $admin = Admin::where('email', $email)->first();

        if (!$admin) {
            $this->error('Admin not found ❌');
            return;
        }

        if (Hash::check($password, $admin->password)) {
            $this->info('Password is correct ✅');
        } else {
            $this->error('Incorrect password ❌');
        }
    }
}
