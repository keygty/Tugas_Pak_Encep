<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectManageController extends Controller
{
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'url'   => ['nullable', 'url', 'max:255'],
            'image' => ['nullable', 'image', 'max:3072'], // maks 3 MB
        ];
    }

    public function index()
    {
        return view('admin.kelola-project', [
            'projects' => Project::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $project = new Project(['title' => $data['title'], 'url' => $data['url'] ?? null]);

        if ($request->hasFile('image')) {
            $project->image = $request->file('image')->store('projects', 'public');
        }

        $project->save();

        return back()->with('success', 'Project ditambahkan.');
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate($this->rules());

        $project->title = $data['title'];
        $project->url   = $data['url'] ?? null;

        if ($request->hasFile('image')) {
            if ($project->image) {
                Storage::disk('public')->delete($project->image);
            }
            $project->image = $request->file('image')->store('projects', 'public');
        } elseif ($request->boolean('remove_image') && $project->image) {
            Storage::disk('public')->delete($project->image);
            $project->image = null;
        }

        $project->save();

        return back()->with('success', 'Project diperbarui.');
    }

    public function destroy(Project $project)
    {
        if ($project->image) {
            Storage::disk('public')->delete($project->image);
        }

        $project->delete();

        return back()->with('success', 'Project dihapus.');
    }
}
