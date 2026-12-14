<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class CreateAdmin extends Command
{
    protected $signature = 'bep:create-admin';
    protected $description = 'Create a new administrator with an interactively entered password';

    public function handle(): int
    {
        if (!$this->input->isInteractive()) {
            $this->error('Run interactively; do not pass a password via command-line arguments.');
            return self::FAILURE;
        }
        $name = $this->ask('Name');
        $email = $this->ask('Email');
        $password = $this->secret('Password (at least 12 characters)');
        $confirmation = $this->secret('Confirm password');
        $validation = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password, 'password_confirmation' => $confirmation],
            ['name' => 'required|string|max:255', 'email' => 'required|email|max:255|unique:users,email', 'password' => 'required|string|min:12|max:72|confirmed']
        );
        if ($validation->fails()) {
            foreach ($validation->errors()->all() as $message) {
                $this->error($message);
            }
            return self::FAILURE;
        }
        $role = Role::findByName('admin', 'web');
        DB::transaction(function () use ($name, $email, $password, $role) {
            $user = User::create(['name' => $name, 'email' => $email, 'password' => $password, 'is_active' => true]);
            $user->assignRole($role);
        });
        $this->info('Administrator created.');
        return self::SUCCESS;
    }
}
