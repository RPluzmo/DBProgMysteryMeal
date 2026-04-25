<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(): View
    {
        return view('admin.roles.index', [
            'users' => User::query()->latest()->paginate(20),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'role' => ['required', Rule::in([User::ROLE_USER, User::ROLE_ADMIN])],
        ]);

        $data = $validator->validate();
        $current = $request->user();

        if ($current->is($user) && $data['role'] !== User::ROLE_ADMIN) {
            return back()->withErrors(['role' => 'Tu nevari noņemt sev administratora tiesības šajā panelī.']);
        }

        $user->update([
            'role' => $data['role'],
        ]);

        return redirect()
            ->route('admin.roles.index')
            ->with('status', 'Loma atjauninata lietotajam ' . $user->name . '.');
    }
}
