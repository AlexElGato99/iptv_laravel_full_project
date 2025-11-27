<?php

namespace App\Http\Controllers;

use App\Models\Tutorial;
use Illuminate\Http\Request;

class TutorialController extends Controller
{
    public function index()
    {
        $tutorials = Tutorial::active()
            ->withCount('steps')
            ->with('steps')
            ->orderBy('sortable')
            ->get();

        return view('tutorial.index', compact('tutorials'));
    }
}
