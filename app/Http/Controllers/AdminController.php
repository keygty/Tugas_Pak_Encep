<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function edit()
    {
        return view('admin.edit', [
            'profile'  => Profile::firstOrFail(),
            'projects' => Project::orderBy('id')->get(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'faculty'   => ['required', 'string', 'max:255'],
            'location'  => ['required', 'string', 'max:255'],
            'about'     => ['required', 'string'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'contact'   => ['nullable', 'string', 'max:100'],
            'photo'     => ['nullable', 'image', 'max:2048'],
        ]);

        $profile = Profile::firstOrFail();

        if ($request->hasFile('photo')) {
            if ($profile->photo) {
                Storage::disk('public')->delete($profile->photo);
            }
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        } else {
            unset($data['photo']);
        }

        $profile->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function storeProject(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'url'   => ['nullable', 'url', 'max:255'],
        ]);

        Project::create($data);

        return back()->with('success', 'Project ditambahkan.');
    }

    public function destroyProject(Project $project)
    {
        $project->delete();

        return back()->with('success', 'Project dihapus.');
    }
}
