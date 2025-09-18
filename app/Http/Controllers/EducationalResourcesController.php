<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class EducationalResourcesController extends Controller
{
    /**
     * Display the educational resources page.
     */
    public function index(): Response
    {
        return Inertia::render('EducationalResourcesPage');
    }
}
