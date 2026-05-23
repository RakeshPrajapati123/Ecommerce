<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="container">

    <form wire:submit="register">

        <!-- Name -->
        <div class="mb-3">

            <x-input-label
                for="name"
                :value="__('Name')"
                class="form-label"
            />

            <x-text-input
                wire:model="name"
                id="name"
                class="form-control"
                type="text"
                name="name"
                required
                autofocus
                autocomplete="name"
            />

            <x-input-error
                :messages="$errors->get('name')"
                class="text-danger mt-1"
            />

        </div>

        <!-- Email -->
        <div class="mb-3">

            <x-input-label
                for="email"
                :value="__('Email')"
                class="form-label"
            />

            <x-text-input
                wire:model="email"
                id="email"
                class="form-control"
                type="email"
                name="email"
                required
                autocomplete="username"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="text-danger mt-1"
            />

        </div>

        <!-- Password -->
        <div class="mb-3">

            <x-input-label
                for="password"
                :value="__('Password')"
                class="form-label"
            />

            <x-text-input
                wire:model="password"
                id="password"
                class="form-control"
                type="password"
                name="password"
                required
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="text-danger mt-1"
            />

        </div>

        <!-- Confirm Password -->
        <div class="mb-3">

            <x-input-label
                for="password_confirmation"
                :value="__('Confirm Password')"
                class="form-label"
            />

            <x-text-input
                wire:model="password_confirmation"
                id="password_confirmation"
                class="form-control"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="text-danger mt-1"
            />

        </div>

        <!-- Register Button -->
        <div class="d-grid mt-4">

            <x-primary-button class="btn btn-success">

                {{ __('Register') }}

            </x-primary-button>

        </div>

        <!-- Login Link -->
        <div class="text-center mt-3">

            <p class="mb-0">

                Already registered?

                <a href="{{ route('login') }}"
                   class="text-decoration-none"
                   wire:navigate>

                    Login

                </a>

            </p>

        </div>

    </form>

</div>