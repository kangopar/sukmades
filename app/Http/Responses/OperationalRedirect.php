<?php

namespace App\Http\Responses;

use App\Domain\Access\EffectiveAccess;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Fortify\Fortify;

final class OperationalRedirect
{
    public static function home(Request $request): string
    {
        $user = $request->user();

        if ($user instanceof User && app(EffectiveAccess::class)->hasActiveAssignment($user)) {
            return route('admin.dashboard', absolute: false);
        }

        return Fortify::redirects('login');
    }
}
