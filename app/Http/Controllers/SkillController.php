<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    private function rules(): array
    {
        return [
            'name'  => ['required', 'string', 'max:100'],
            'level' => ['required', 'integer', 'min:0', 'max:100'],
            'note'  => ['nullable', 'string', 'max:50'],
        ];
    }

    public function index()
    {
        return view('admin.skills', [
            'skills' => Skill::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['note'] = $data['note'] ?: 'learning';

        Skill::create($data);

        return back()->with('success', 'Skill ditambahkan.');
    }

    public function update(Request $request, Skill $skill)
    {
        $data = $request->validate($this->rules());
        $data['note'] = $data['note'] ?: 'learning';

        $skill->update($data);

        return back()->with('success', 'Skill diperbarui.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();

        return back()->with('success', 'Skill dihapus.');
    }
}
