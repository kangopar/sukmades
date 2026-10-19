<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Domain\Access\AccessAuditor;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

final class RecordAuthentication
{
    public function __construct(private readonly AccessAuditor $auditor) {}

    public function login(Login $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        $this->auditor->record($event->user, 'auth.login');
    }

    public function failed(Failed $event): void
    {
        $this->auditor->record(null, 'auth.login_failed');
    }

    public function logout(Logout $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        $this->auditor->record($event->user, 'auth.logout');
    }
}
