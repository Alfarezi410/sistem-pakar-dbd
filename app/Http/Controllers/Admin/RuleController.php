<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rule;
use App\Models\Symptom;
use Illuminate\Http\Request;

class RuleController extends Controller
{
    public function index()
    {
        $rules = Rule::all();
        return view('admin.rules.index', compact('rules'));
    }

    public function create()
    {
        $symptoms = Symptom::all();
        return view('admin.rules.create', compact('symptoms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:rules,code',
            'name' => 'required|string|max:255',
            'required_symptoms' => 'nullable|array',
            'optional_symptoms' => 'nullable|array',
            'threshold' => 'required|numeric|min:0|max:1',
            'risk_level' => 'required|in:tinggi,sedang,rendah',
        ]);

        $validated['required_symptoms'] = $validated['required_symptoms'] ?? [];
        $validated['optional_symptoms'] = $validated['optional_symptoms'] ?? [];

        Rule::create($validated);

        return redirect()->route('admin.rules.index')->with('success', 'Aturan berhasil ditambahkan.');
    }

    public function edit(Rule $rule)
    {
        $symptoms = Symptom::all();
        return view('admin.rules.edit', compact('rule', 'symptoms'));
    }

    public function update(Request $request, Rule $rule)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:rules,code,' . $rule->id,
            'name' => 'required|string|max:255',
            'required_symptoms' => 'nullable|array',
            'optional_symptoms' => 'nullable|array',
            'threshold' => 'required|numeric|min:0|max:1',
            'risk_level' => 'required|in:tinggi,sedang,rendah',
        ]);

        $validated['required_symptoms'] = $validated['required_symptoms'] ?? [];
        $validated['optional_symptoms'] = $validated['optional_symptoms'] ?? [];

        $rule->update($validated);

        return redirect()->route('admin.rules.index')->with('success', 'Aturan berhasil diperbarui.');
    }

    public function destroy(Rule $rule)
    {
        $rule->delete();
        return redirect()->route('admin.rules.index')->with('success', 'Aturan berhasil dihapus.');
    }
}
