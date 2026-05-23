<?php

namespace App\Livewire\Actions;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class Logout
{
    /**
     * Log the current user out of the application.
     */
    public function __invoke(): void
{
    Auth::logout();

    request()->Session()->invalidate();
    request()->Session()->regenerateToken();

    redirect()->route('login');
}
}
