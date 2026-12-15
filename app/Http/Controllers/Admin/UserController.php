<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        return view('admin.users.index', [
            'users' => User::search($q)->orderBy('last_name')->orderBy('first_name')->paginate(25)->withQueryString(),
            'roles' => Role::orderBy('id')->get(),
            'q' => $q,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate(['role_id' => ['required', 'integer', 'exists:roles,id']]);

        if ($user->is($request->user())) {
            return back()->withErrors(['role' => 'Jūs nevarat mainīt savu lomu.']);
        }

        $user->role_id = $data['role_id']; // role_id isn't fillable on purpose
        $user->save();

        return back()->with('status', "Lietotāja {$user->name} loma atjaunināta.");
    }
}
