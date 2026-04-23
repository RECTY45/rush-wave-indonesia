<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogSuccessfulLogin
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Login $event): void
    {
        \App\Models\ActivityLog::create([
            'user_id' => $event->user->id,
            'action' => 'Masuk',
            'description' => 'Pengguna ' . $event->user->username . ' berhasil masuk ke sistem.',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
        
        // Update user last login info
        $event->user->update([
            'last_login_time' => now(),
            'last_login_ip' => request()->ip()
        ]);
    }
}
