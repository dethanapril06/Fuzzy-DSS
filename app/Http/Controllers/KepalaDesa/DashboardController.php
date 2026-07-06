<?php

namespace App\Http\Controllers\KepalaDesa;

use App\Http\Controllers\Controller;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\Assessment;
use App\Models\Result;

class DashboardController extends Controller
{
    /**
     * Display dashboard with statistics
     */
    public function index()
    {
        $alternativeCount = Alternative::count();
        $criteriaCount = Criteria::count();
        $assessmentCount = Assessment::count();
        $resultCount = Result::count();
        $recentResults = Result::with('details')->latest('created_at')->take(5)->get();
        
        return view('kepala-desa.dashboard', compact(
            'alternativeCount',
            'criteriaCount',
            'assessmentCount',
            'resultCount',
            'recentResults'
        ));
    }
}
