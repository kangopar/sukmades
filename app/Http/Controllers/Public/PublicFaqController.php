<?php

namespace App\Http\Controllers\Public;

use App\Domain\PublicSite\PublicBoard;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class PublicFaqController extends Controller
{
    public function __invoke(PublicBoard $board): Response
    {
        return Inertia::render('public/Faq', [
            'items' => $board->faqs(),
        ]);
    }
}
