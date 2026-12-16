<?php

namespace App\Listeners;

use App\Models\User;
use App\Services\AuditService;
use Illuminate\Auth\Events\Login;

class LogSuccessfulLogin
{
    /**
     * Create the event listener.
     */
    public function __construct(
        private readonly AuditService $auditService,
    ) {
    }

    /**
     * Handle the event.
     */
    public function handle(Login $event): void
    {
        if (!$event->user instanceof User) {
            return;
        }

        $this->auditService->log(
            auditable: $event->user,
            event: 'login',
            explicitCauser: $event->user);
    }
}
