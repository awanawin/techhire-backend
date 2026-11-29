<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Pekerjaan;
use App\Models\RecruiterProfile;
use App\Models\Skill;
use App\Models\User;
use App\Services\ModerationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OperationsController extends Controller
{
    public function index(Request $request, string $section)
    {
        abort_unless(in_array($section, ['recruiters', 'jobs', 'skills', 'categories', 'admins']), 404);
        if ($section === 'admins') {
            abort_unless($request->user()->role === 'SUPER_ADMIN', 403);
        }
        $query = match ($section) {
            'recruiters' => RecruiterProfile::with('user', 'company')->orderByRaw("verification_status = 'PENDING' desc"),
            'jobs' => Pekerjaan::with('recruiter.company')->latest(),
            'skills' => Skill::orderBy('name'),
            'categories' => Category::orderBy('name'),
            'admins' => User::whereIn('role', ['ADMIN', 'SUPER_ADMIN'])->orderBy('name'),
        };

        return view('pages.portal.operations', ['section' => $section, 'records' => $query->paginate(20)]);
    }

    public function master(Request $request, string $section, ?int $id = null)
    {
        abort_unless(in_array($section, ['skills', 'categories']), 404);
        $model = $section === 'skills' ? Skill::class : Category::class;
        $request->merge(['name' => trim($request->input('name', ''))]);
        $data = $request->validate(['name' => ['required', 'string', 'max:255', Rule::unique($section)->ignore($id)], 'is_active' => ['required', 'boolean']]);
        DB::transaction(function () use ($model, $id, $data, $request) {
            $item = $id ? $model::whereKey($id)->lockForUpdate()->firstOrFail() : new $model;
            $item->fill($data)->save();
            activity()->causedBy($request->user())->performedOn($item)->log('MASTER_UPDATED');
        });

        return back()->with('status', 'Data master disimpan.');
    }

    public function deleteMaster(Request $request, string $section, int $id)
    {
        abort_unless(in_array($section, ['skills', 'categories']), 404);
        $model = $section === 'skills' ? Skill::class : Category::class;
        DB::transaction(function () use ($model, $id, $section, $request) {
            $item = $model::whereKey($id)->lockForUpdate()->firstOrFail();
            if ($item->pekerjaan()->exists() || ($section === 'skills' && $item->applicants()->exists())) {
                throw ValidationException::withMessages(['master' => 'Data sudah digunakan. Nonaktifkan agar riwayat tetap tersimpan.']);
            }
            activity()->causedBy($request->user())->performedOn($item)->log('MASTER_DELETED');
            $item->delete();
        });

        return back()->with('status', 'Data master dihapus.');
    }

    public function withdraw(Request $request, int $id)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:1000']]);
        app(ModerationService::class)->withdraw($request->user(), $id, $data['reason']);

        return back()->with('status', 'Lowongan ditarik secara permanen.');
    }

    public function admin(Request $request, ?int $id = null)
    {
        abort_unless($request->user()->role === 'SUPER_ADMIN', 403);
        $data = $request->validate($id ? ['role' => ['required', 'in:ADMIN,SUPER_ADMIN']] : [
            'name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], 'role' => ['required', 'in:ADMIN,SUPER_ADMIN'],
        ]);
        DB::transaction(function () use ($id, $data, $request) {
            // Serializes role changes and prevents removing the last super administrator.
            $admins = User::whereIn('role', ['ADMIN', 'SUPER_ADMIN'])->lockForUpdate()->get();
            $user = $id ? $admins->firstWhere('id', $id) : new User;
            abort_unless($user, 404);
            if ($id && $user->role === 'SUPER_ADMIN' && $data['role'] === 'ADMIN' && $admins->where('role', 'SUPER_ADMIN')->count() <= 1) {
                throw ValidationException::withMessages(['role' => 'Super Admin terakhir tidak dapat diturunkan.']);
            }
            unset($data['password_confirmation']);
            $user->fill($data)->save();
            activity()->causedBy($request->user())->performedOn($user)->withProperties(['role' => $user->role])->log('ADMIN_UPDATED');
        });

        return redirect()->route('operations.admins.index')->with('status', 'Akun admin disimpan.');
    }

    public function deleteAdmin(Request $request, int $id)
    {
        abort_unless($request->user()->role === 'SUPER_ADMIN', 403);
        DB::transaction(function () use ($id, $request) {
            $admins = User::whereIn('role', ['ADMIN', 'SUPER_ADMIN'])->lockForUpdate()->get();
            $user = $admins->firstWhere('id', $id);
            abort_unless($user, 404);
            if ($user->id === $request->user()->id || ($user->role === 'SUPER_ADMIN' && $admins->where('role', 'SUPER_ADMIN')->count() <= 1)) {
                throw ValidationException::withMessages(['admin' => 'Akun sendiri atau Super Admin terakhir tidak dapat dihapus.']);
            }
            activity()->causedBy($request->user())->performedOn($user)->log('ADMIN_DELETED');
            $user->tokens()->delete();
            $user->delete();
        });

        return back()->with('status', 'Akun admin dihapus.');
    }
}
