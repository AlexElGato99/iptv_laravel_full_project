<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tutorial;
use App\Models\TutorialStep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TutorialController extends Controller
{
    public function index()
    {
        $tutorials = Tutorial::withCount('steps')->orderBy('sortable')->paginate(20);
        return view('admin.tutorial.index', compact('tutorials'));
    }

    public function create()
    {
        return view('admin.tutorial.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'icon_image' => 'nullable|image|max:2048',
            'status' => 'required|in:active,passive',
            'sortable' => 'nullable|integer',
        ]);

        $data = $request->only(['name', 'icon', 'status', 'sortable']);

        if ($request->hasFile('icon_image')) {
            $data['icon_image'] = $request->file('icon_image')->store('tutorials/icons', 'public');
        }

        $tutorial = Tutorial::create($data);

        return redirect()->route('admin.tutorial.edit', $tutorial)
            ->with('success', 'Tutorial created successfully. Now add steps!');
    }

    public function edit(Tutorial $tutorial)
    {
        $tutorial->load('steps');
        return view('admin.tutorial.edit', compact('tutorial'));
    }

    public function update(Request $request, Tutorial $tutorial)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'icon_image' => 'nullable|image|max:2048',
            'status' => 'required|in:active,passive',
            'sortable' => 'nullable|integer',
        ]);

        $data = $request->only(['name', 'icon', 'status', 'sortable']);

        if ($request->hasFile('icon_image')) {
            // Delete old icon image
            if ($tutorial->icon_image) {
                Storage::disk('public')->delete($tutorial->icon_image);
            }
            $data['icon_image'] = $request->file('icon_image')->store('tutorials/icons', 'public');
        }

        $tutorial->update($data);

        return redirect()->route('admin.tutorial.index')
            ->with('success', 'Tutorial updated successfully');
    }

    public function destroy(Tutorial $tutorial)
    {
        // Delete icon image
        if ($tutorial->icon_image) {
            Storage::disk('public')->delete($tutorial->icon_image);
        }

        // Delete all step images
        foreach ($tutorial->steps as $step) {
            if ($step->image) {
                Storage::disk('public')->delete($step->image);
            }
        }

        $tutorial->delete();

        return redirect()->route('admin.tutorial.index')
            ->with('success', 'Tutorial deleted successfully');
    }

    public function storeStep(Request $request, Tutorial $tutorial)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'step_number' => 'required|integer',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['title', 'content', 'step_number']);
        $data['tutorial_id'] = $tutorial->id;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('tutorials', 'public');
        }

        TutorialStep::create($data);

        return redirect()->route('admin.tutorial.edit', $tutorial)
            ->with('success', 'Step added successfully');
    }

    public function updateStep(Request $request, Tutorial $tutorial, TutorialStep $step)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'step_number' => 'required|integer',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['title', 'content', 'step_number']);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($step->image) {
                Storage::disk('public')->delete($step->image);
            }
            $data['image'] = $request->file('image')->store('tutorials', 'public');
        }

        $step->update($data);

        return redirect()->route('admin.tutorial.edit', $tutorial)
            ->with('success', 'Step updated successfully');
    }

    public function destroyStep(Tutorial $tutorial, TutorialStep $step)
    {
        if ($step->image) {
            Storage::disk('public')->delete($step->image);
        }

        $step->delete();

        return redirect()->route('admin.tutorial.edit', $tutorial)
            ->with('success', 'Step deleted successfully');
    }
}
