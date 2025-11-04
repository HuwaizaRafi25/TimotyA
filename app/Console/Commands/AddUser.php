<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class AddUser extends Command
{

    protected $signature = 'user:add';

    protected $description = 'Command description';

    public function handle()
    {
        $name = $this->ask('Name');
        $email = $this->ask('Email');
        $password = $this->secret('Password');

        // Validasi sederhana
        if (User::where('email', $email)->exists()) {
            $this->error('Email already exists!');
            return;
        }

        $user = User::create([
            'email' => $email,
            'name' => $name,
            'password' => Hash::make($password),
        ]);

        $this->info("Admin user {$user->name} has been created.");
    }
}
