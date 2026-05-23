<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        if (auth()->user()->is_admin == 1) {

            $this->redirectIntended(
                default: '/admin/dashboard',
                navigate: true
            );
        } else {

            $this->redirectIntended(
                default: '/home',
                navigate: true
            );
        }
    }
}; ?>

<div class="container">

    <!-- Session Status -->
    <x-auth-session-status
        class="alert alert-success mb-3"
        :status="session('status')" />

    <form wire:submit="login">

        <!-- Email -->
        <div class="mb-3">

            <x-input-label
                for="email"
                :value="__('Email')"
                class="form-label" />

            <x-text-input
                wire:model="form.email"
                id="email"
                class="form-control"
                type="email"
                name="email"
                required
                autofocus
                autocomplete="username" />

            <x-input-error
                :messages="$errors->get('form.email')"
                class="text-danger mt-1" />

        </div>

        <!-- Password -->
        <div class="mb-3">

            <x-input-label
                for="password"
                :value="__('Password')"
                class="form-label" />

            <x-text-input
                wire:model="form.password"
                id="password"
                class="form-control"
                type="password"
                name="password"
                required
                autocomplete="current-password" />

            <x-input-error
                :messages="$errors->get('form.password')"
                class="text-danger mt-1" />

        </div>

        <!-- Remember Me -->
        <div class="form-check mb-3">

            <input
                wire:model="form.remember"
                id="remember"
                type="checkbox"
                class="form-check-input"
                name="remember">

            <label for="remember" class="form-check-label">
                Remember Me
            </label>

        </div>

        <!-- Forgot Password -->
        <div class="mb-3 text-end">

            @if (Route::has('password.request'))

            <a href="{{ route('password.request') }}"
                class="text-decoration-none"
                wire:navigate>

                Forgot your password?

            </a>

            @endif

        </div>

        <!-- Login Button -->
        <div class="d-grid">

            <x-primary-button class="btn btn-primary">

                {{ __('Log in') }}

            </x-primary-button>

        </div>

        <!-- Register Link -->
        <div class="text-center mt-3">

            <p class="mb-0">

                Don't have an account?

                <a href="{{ route('register') }}"
                    class="text-decoration-none">

                    Register

                </a>

            </p>

        </div>

    </form>

</div>