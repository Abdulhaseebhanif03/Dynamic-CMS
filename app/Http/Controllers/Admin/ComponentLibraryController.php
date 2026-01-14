<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ComponentLibrary;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ComponentLibraryController extends Controller
{
    /**
     * Display component library
     */
    public function index(Request $request)
    {
        $category = $request->get('category');

        $query = ComponentLibrary::orderBy('sort_order');

        if ($category) {
            $query->where('category', $category);
        }

        $components = $query->paginate(20);

        $categories = ComponentLibrary::select('category')
            ->distinct()
            ->pluck('category');

        return view('admin.component-library.index', compact('components', 'categories', 'category'));
    }

    /**
     * Show form to create new component
     */
    public function create()
    {
        return view('admin.component-library.create');
    }

    /**
     * Store new component
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'component_path' => 'required|string',
            'description' => 'nullable|string',
            'default_settings' => 'nullable|json',
            'editable_fields' => 'nullable|json',
            'preview_image' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');

        if (isset($validated['default_settings'])) {
            $validated['default_settings'] = json_decode($validated['default_settings'], true);
        }

        if (isset($validated['editable_fields'])) {
            $validated['editable_fields'] = json_decode($validated['editable_fields'], true);
        }

        ComponentLibrary::create($validated);

        return redirect()
            ->route('admin.component-library.index')
            ->with('success', 'Component added to library successfully!');
    }

    /**
     * Show form to edit component
     */
    public function edit(ComponentLibrary $componentLibrary)
    {
        return view('admin.component-library.edit', compact('componentLibrary'));
    }

    /**
     * Update component
     */
    public function update(Request $request, ComponentLibrary $componentLibrary)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'component_path' => 'required|string',
            'description' => 'nullable|string',
            'default_settings' => 'nullable|json',
            'editable_fields' => 'nullable|json',
            'preview_image' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');

        if (isset($validated['default_settings'])) {
            $validated['default_settings'] = json_decode($validated['default_settings'], true);
        }

        if (isset($validated['editable_fields'])) {
            $validated['editable_fields'] = json_decode($validated['editable_fields'], true);
        }

        $componentLibrary->update($validated);

        return redirect()
            ->route('admin.component-library.index')
            ->with('success', 'Component updated successfully!');
    }

    /**
     * Delete component
     */
    public function destroy(ComponentLibrary $componentLibrary)
    {
        $componentLibrary->delete();

        return redirect()
            ->route('admin.component-library.index')
            ->with('success', 'Component deleted successfully!');
    }

    /**
     * Toggle component active status
     */
    public function toggleActive(ComponentLibrary $componentLibrary)
    {
        $componentLibrary->update([
            'is_active' => !$componentLibrary->is_active
        ]);

        return back()->with('success', 'Component status updated!');
    }

    /**
     * Get component details (for AJAX)
     */
    public function show(ComponentLibrary $componentLibrary)
    {
        return response()->json($componentLibrary);
    }
}