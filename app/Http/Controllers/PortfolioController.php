<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Project;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('portfolio.home', [
            'profile'  => Profile::firstOrFail(),
            'projects' => Project::orderBy('id')->get(),
        ]);
    }
}
