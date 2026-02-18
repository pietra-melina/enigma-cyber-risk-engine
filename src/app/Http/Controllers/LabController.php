<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use Illuminate\Http\Request;

class LabController extends Controller
{
    public function index()
    {
        $cases = CaseStudy::with('module')->latest()->paginate(10);
        return view('lab.index', compact('cases'));
    }

    public function show(CaseStudy $caseStudy)
    {
        return view('lab.show', compact('caseStudy'));
    }
}
