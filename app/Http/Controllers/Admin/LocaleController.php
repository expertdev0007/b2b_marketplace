<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Locale;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    public function index()
    {
        $locales = Locale::latest()->paginate(20);
        return view('admin.settings.locales.index', compact('locales'));
    }

    public function create()
    {
        return view('admin.settings.locales.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:10|unique:locales,code',
            'name' => 'required|string|max:255',
            'direction' => 'required|in:LTR,RTL',
        ]);

        Locale::create($validated);

        return redirect()->route('admin.settings.locales.index')
            ->with('success', 'Locale created successfully!');
    }

    public function edit(Locale $locale)
    {
        return view('admin.settings.locales.edit', compact('locale'));
    }

    public function update(Request $request, Locale $locale)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:10|unique:locales,code,' . $locale->id,
            'name' => 'required|string|max:255',
            'direction' => 'required|in:LTR,RTL',
        ]);

        $locale->update($validated);

        return redirect()->route('admin.settings.locales.index')
            ->with('success', 'Locale updated successfully!');
    }

    public function destroy(Locale $locale)
    {
        $locale->delete();
        return redirect()->route('admin.settings.locales.index')
            ->with('success', 'Locale deleted successfully!');
    }
}

