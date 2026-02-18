<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CaseStudyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cases = \App\Models\CaseStudy::with('module')->latest()->paginate(10);
        return view('admin.cases.index', compact('cases'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $modules = \App\Models\Module::orderBy('title')->get();
        return view('admin.cases.create', compact('modules'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'module_id' => ['required','exists:modules,id'],
            'title' => ['required','string','max:140'],
            'scenario' => ['required','string'],
            'answer_type' => ['required','in:exact,regex,hash'],
            'expected_answer' => ['required','string'],
            'max_score' => ['required','integer','min:1','max:1000'],
        ]);
        \App\Models\CaseStudy::create($data);
        return redirect()->route('cases.index')->with('status', 'Case created ✅');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Não usado
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(\App\Models\CaseStudy $case)
    {
        $modules = \App\Models\Module::orderBy('title')->get();
        return view('admin.cases.edit', compact('case', 'modules'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\CaseStudy $case)
    {
        $data = $request->validate([
            'module_id' => ['required','exists:modules,id'],
            'title' => ['required','string','max:140'],
            'scenario' => ['required','string'],
            'answer_type' => ['required','in:exact,regex,hash'],
            'expected_answer' => ['required','string'],
            'max_score' => ['required','integer','min:1','max:1000'],
        ]);
        $case->update($data);
        return redirect()->route('cases.index')->with('status', 'Case updated ✅');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\CaseStudy $case)
    {
        $case->delete();
        return redirect()->route('cases.index')->with('status', 'Case deleted 🗑️');
    }
}
