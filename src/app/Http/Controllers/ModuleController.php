<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $modules = \App\Models\Module::latest()->paginate(10);
        return view('admin.modules.index', compact('modules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.modules.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required','string','max:120'],
            'description' => ['nullable','string'],
            'is_active' => ['nullable','boolean'], // Retained for consistency
        ]);
        $data['is_active'] = (bool)($data['is_active'] ?? false);
        \App\Models\Module::create($data);
        return redirect()->route('modules.index')->with('status', 'Module created ✅');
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
    public function edit(\App\Models\Module $module)
    {
        return view('admin.modules.edit', compact('module'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\Module $module)
    {
        $data = $request->validate([
            'title' => ['required','string','max:120'],
            'description' => ['nullable','string'],
            'is_active' => ['nullable','boolean'], // Retained for consistency
        ]);
        $data['is_active'] = (bool)($data['is_active'] ?? false);
        $module->update($data);
        return redirect()->route('modules.index')->with('status', 'Module updated ✅');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\Module $module)
    {
        $module->delete();
        return redirect()->route('modules.index')->with('status', 'Module deleted 🗑️');
    }
}
