<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class CulinaryResourcesController extends Controller
{
    /**
     * Display the culinary resources page.
     */
    public function index(): Response
    {
        return Inertia::render('CulinaryResourcesPage');
    }
}
