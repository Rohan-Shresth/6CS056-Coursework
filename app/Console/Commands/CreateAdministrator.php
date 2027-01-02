<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

#[Signature('fitzone:create-admin')]
#[Description('Create or update a FitZone administrator account using hidden password prompts')]
class CreateAdministrator extends Command
{
    public function handle(): int
    {
        $name = $this->ask('Administrator full name');
        $email = $this->ask('Administrator email');
        $password = $this->secret('Administrator password');
        $passwordConfirmation = $this->secret('Confirm administrator password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Password::min(12)->letters()->numbers()],
        ]);

        if ($validator->fails()) {
            $this->error('Administrator details are invalid. No account was changed.');

            return self::FAILURE;
        }

        $validated = $validator->validated();
        $administrator = User::query()->firstOrNew(['email' => $validated['email']]);
        $administrator->name = $validated['name'];
        $administrator->password = $validated['password'];
        $administrator->role = User::ROLE_ADMIN;
        $administrator->save();

        $this->info('Administrator account is ready.');

        return self::SUCCESS;
    }
}
