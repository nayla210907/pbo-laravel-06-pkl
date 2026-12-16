<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMentorRequest;
use App\Http\Requests\Admin\UpdateMentorRequest;
use App\Models\Company;
use App\Models\Mentor;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class MentorController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Mentor::class);

        $search = trim((string) $request->input('q', ''));
        $type = (string) $request->input('type', '');
        $companyId = (string) $request->input('company_id', '');

        $mentors = Mentor::query()
            ->with(['user', 'company'])
            ->withCount(['academicRegistrations', 'companyRegistrations'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('nip_or_code', 'like', "%{$search}%")
                        ->orWhere('expertise', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
                });
            })
            ->when($type !== '', fn ($q) => $q->where('type', $type))
            ->when($companyId !== '', fn ($q) => $q->where('company_id', (int) $companyId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $companies = Company::query()->orderBy('name')->get();

        return view('admin.mentors.index', compact('mentors', 'companies', 'search', 'type', 'companyId'));
    }

    public function create(): View
    {
        $this->authorize('create', Mentor::class);
        $companies = Company::query()->where('is_active', true)->orderBy('name')->get();

        return view('admin.mentors.create', compact('companies'));
    }

    public function store(StoreMentorRequest $request): RedirectResponse
    {
        $this->authorize('create', Mentor::class);
        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => User::ROLE_PEMBIMBING,
                'is_active' => true,
            ]);

            Mentor::create([
                'user_id' => $user->id,
                'company_id' => $data['type'] === Mentor::TYPE_COMPANY ? ($data['company_id'] ?? null) : null,
                'nip_or_code' => $data['nip_or_code'],
                'type' => $data['type'],
                'expertise' => $data['expertise'] ?? null,
                'phone' => $data['phone'] ?? null,
            ]);
        });

        return redirect()->route('admin.mentors.index')->with('status', 'Data pembimbing berhasil ditambahkan.');
    }

    public function show(Mentor $mentor): View
    {
        $this->authorize('view', $mentor);
        $mentor->load(['user', 'company']);

        $registrations = Registration::query()
            ->with(['student.user', 'company'])
            ->forMentor($mentor)
            ->latest()
            ->get();

        return view('admin.mentors.show', compact('mentor', 'registrations'));
    }

    public function edit(Mentor $mentor): View
    {
        $this->authorize('update', $mentor);
        $mentor->load('user');
        $companies = Company::query()->orderBy('name')->get();

        return view('admin.mentors.edit', compact('mentor', 'companies'));
    }

    public function update(UpdateMentorRequest $request, Mentor $mentor): RedirectResponse
    {
        $this->authorize('update', $mentor);
        $data = $request->validated();

        DB::transaction(function () use ($mentor, $data): void {
            $userPayload = [
                'name' => $data['name'],
                'email' => $data['email'],
                'is_active' => (bool) $data['is_active'],
            ];

            if (! empty($data['password'])) {
                $userPayload['password'] = Hash::make($data['password']);
            }

            $mentor->user->update($userPayload);
            $mentor->update([
                'company_id' => $data['type'] === Mentor::TYPE_COMPANY ? ($data['company_id'] ?? null) : null,
                'nip_or_code' => $data['nip_or_code'],
                'type' => $data['type'],
                'expertise' => $data['expertise'] ?? null,
                'phone' => $data['phone'] ?? null,
            ]);
        });

        return redirect()->route('admin.mentors.index')->with('status', 'Data pembimbing berhasil diperbarui.');
    }

    public function destroy(Mentor $mentor): RedirectResponse
    {
        $this->authorize('delete', $mentor);

        DB::transaction(function () use ($mentor): void {
            $mentor->user->deactivate();
            $mentor->delete();
        });

        return redirect()->route('admin.mentors.index')->with('status', 'Pembimbing dinonaktifkan dan diarsipkan tanpa menghapus riwayat bimbingan.');
    }
}
