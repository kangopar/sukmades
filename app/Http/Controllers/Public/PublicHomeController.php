<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ServiceType;
use Inertia\Inertia;
use Inertia\Response;

class PublicHomeController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('public/Home', [
            'categories' => ServiceType::query()
                ->where('is_active', true)
                ->whereNotNull('icon_key')
                ->orderBy('name')
                ->get(['name', 'icon_key'])
                ->map(fn (ServiceType $type) => [
                    'name' => $type->name,
                    'icon' => $type->icon_key,
                ])
                ->values(),
        ]);
    }
}
