<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatalogRule;
use Illuminate\Http\Request;

class CatalogRuleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    public function index()
    {
        $rules = CatalogRule::latest()->paginate(20);
        return view('admin.marketing.catalog-rules.index', compact('rules'));
    }

    public function create()
    {
        return view('admin.marketing.catalog-rules.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'status' => 'required|in:active,inactive',
            'priority' => 'required|integer|min:0',
        ]);

        CatalogRule::create($validated);

        return redirect()->route('admin.marketing.catalog-rules.index')
            ->with('success', 'Catalog rule created successfully!');
    }
}

