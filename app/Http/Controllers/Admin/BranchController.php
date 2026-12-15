<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    public function index()
    {
        return view('admin.branches.index', [
            'branches' => Branch::withCount('books')->orderBy('location')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['location' => ['required', 'string', 'max:200', 'unique:branches,location']]);
        Branch::create($data);

        return back()->with('status', 'Filiāle pievienota.');
    }

    public function update(Request $request, Branch $branch)
    {
        $data = $request->validate([
            'location' => ['required', 'string', 'max:200', Rule::unique('branches', 'location')->ignore($branch->id)],
        ]);
        $branch->update($data);

        return back()->with('status', 'Filiāle pārdēvēta.');
    }
}
