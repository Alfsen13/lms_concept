<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\RecommendationService;

class RecommendationController extends Controller
{
    protected RecommendationService $service;

    public function __construct(RecommendationService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $user = $request->user();
        if (!$user) return response()->json([], 401);

        $materials = $this->service->recommendForUser($user->id);
        return response()->json($materials);
    }
}
