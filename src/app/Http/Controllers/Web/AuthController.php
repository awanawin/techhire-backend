<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['email'] = strtolower(trim($credentials['email']));
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended($this->destination($request->user()));
    }

    public function register(Request $request)
    {
        $request->merge(['email' => strtolower(trim($request->input('email', '')))]);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['APPLICANT', 'RECRUITER'])],
        ]);
        $validated['email'] = strtolower(trim($validated['email']));

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => $validated['role'],
            ]);
            if ($validated['role'] === 'APPLICANT') {
                $user->applicantProfile()->create(['full_name' => $validated['name']]);
            } else {
                $user->recruiterProfile()->create([]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($this->destination($user));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function destination(User $user): string
    {
        return match ($user->role) {
            'APPLICANT' => route('jobs.index'),
            'RECRUITER' => route('recruiter.dashboard'),
            'ADMIN', 'SUPER_ADMIN' => route('operations.recruiters.index'),
            default => route('home'),
        };
    }
}
