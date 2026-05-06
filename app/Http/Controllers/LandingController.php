<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\ClassRoom;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Display the landing page.
     */
    public function index(): View
    {
        // Fetch public materials (limit to 6)
        $publicMaterials = Material::where('access_level', 'public')
            ->limit(6)
            ->get();

        // Fetch latest classes (limit to 6)
        $latestClasses = ClassRoom::latest()
            ->limit(6)
            ->get();

        return view('landing', compact('publicMaterials', 'latestClasses'));
    }
}
