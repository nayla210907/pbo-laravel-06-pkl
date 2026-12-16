<?php

namespace App\Http\Controllers\Admin;

use App\Domain\PKL\Services\PklProgressMonitor;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStudentRequest;
use App\Http\Requests\Admin\UpdateStudentRequest;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __construct(
        private readonly PklProgressMonitor $progressMonitor
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Student::class);

        $search = trim((string) $request->input('q', ''));
        $studyProgram = (string) $request->input('study_program', '');
        $batchYear = (string) $request->input('batch_year', '');
        $status = (string) $request->input('status', '');

        $students = Student::query()
            ->with(['user', 'activeRegistration.company'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('nim', 'like', "%{$search}%")
                        ->orWhere('study_program', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
                });
            })
            ->when($studyProgram !== '', fn ($q) => $q->where('study_program', $studyProgram))
            ->when($batchYear !== '', fn ($q) => $q->where('batch_year', (int) $batchYear))
            ->when($status !== '', function ($q) use ($status): void {
                $q->whereHas('user', fn ($u) => $u->where('is_active', $status === 'active'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $studyPrograms = Student::query()->distinct()->orderBy('study_program')->pluck('study_program');
        $batchYears = Student::query()->distinct()->orderByDesc('batch_year')->pluck('batch_year');

        return view('admin.students.index', compact('students', 'studyPrograms', 'batchYears', 'search', 'studyProgram', 'batchYear', 'status'));
    }

    public function create(): View
    {
        $this->authorize('create', Student::class);

        return view('admin.students.create');
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $this->authorize('create', Student::class);
        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => User::ROLE_MAHASISWA,
                'is_active' => true,
            ]);

            Student::create([
                'user_id' => $user->id,
                'nim' => $data['nim'],
                'study_program' => $data['study_program'],
                'faculty' => $data['faculty'] ?? null,
                'batch_year' => $data['batch_year'],
                'semester' => $data['semester'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
            ]);
        });

        return redirect()->route('admin.students.index')->with('status', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function show(Student $student): View
    {
        $this->authorize('view', $student);

        $student->load(['user', 'registrations.company', 'registrations.academicMentor.user', 'registrations.companyMentor.user']);
        $latestRegistration = $student->activeOrPendingRegistration() ?? $student->latestRegistration;
        $monitoring = $latestRegistration ? $this->progressMonitor->monitor($latestRegistration) : null;

        return view('admin.students.show', compact('student', 'monitoring'));
    }

    public function edit(Student $student): View
    {
        $this->authorize('update', $student);
        $student->load('user');

        return view('admin.students.edit', compact('student'));
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $this->authorize('update', $student);
        $data = $request->validated();

        DB::transaction(function () use ($student, $data): void {
            $userPayload = [
                'name' => $data['name'],
                'email' => $data['email'],
                'is_active' => (bool) $data['is_active'],
            ];

            if (! empty($data['password'])) {
                $userPayload['password'] = Hash::make($data['password']);
            }

            $student->user->update($userPayload);
            $student->update([
                'nim' => $data['nim'],
                'study_program' => $data['study_program'],
                'faculty' => $data['faculty'] ?? null,
                'batch_year' => $data['batch_year'],
                'semester' => $data['semester'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
            ]);
        });

        return redirect()->route('admin.students.index')->with('status', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $this->authorize('delete', $student);

        DB::transaction(function () use ($student): void {
            $student->user->deactivate();
            $student->delete();
        });

        return redirect()->route('admin.students.index')->with('status', 'Mahasiswa dinonaktifkan dan diarsipkan tanpa menghapus riwayat akademik.');
    }
}
