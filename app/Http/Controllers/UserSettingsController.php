<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserSettingsController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $languages = config('visionsop.languages');
        return view('settings.index', compact('user', 'languages'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $request->user()->id],
            'preferred_language' => ['required', 'string', 'max:5'],
            'theme' => ['required', 'in:light,dark'],
        ]);

        $request->user()->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }

    public function exportHistory(Request $request): View
    {
        $exports = $request->user()->exports()
            ->with('project')
            ->latest()
            ->paginate(20);

        return view('settings.export-history', compact('exports'));
    }
}
