<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';
    protected $description = 'Create a secure admin';

    public function handle()
    {
        $name = $this->ask('Name');
        $email = $this->ask('Email');
        $phone = $this->ask('Phone number');
        $password = $this->secret('Password');

        Admin::create([
            'name' => $name,
            'email' => $email,
            'phone' => Crypt::encryptString($phone),
            'password' => Hash::make($password),
        ]);

        $this->info('Admin created successfully ✅');
    }
}
