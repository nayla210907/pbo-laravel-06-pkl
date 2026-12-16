<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Logbook;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogbookController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Logbook::class);

        $search = trim((string) $request->input('q', ''));
        $status = (string) $request->input('status', '');
        $companyId = (string) $request->input('company_id', '');
        $studentId = (string) $request->input('student_id', '');

        $logbooks = Logbook::query()
            ->with(['registration.student.user', 'registration.company', 'reviewer'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('activity_title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('registration.student.user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($companyId !== '', fn ($q) => $q->whereHas('registration', fn ($r) => $r->where('company_id', (int) $companyId)))
            ->when($studentId !== '', fn ($q) => $q->whereHas('registration', fn ($r) => $r->where('student_id', (int) $studentId)))
            ->orderByDesc('activity_date')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $companies = Company::query()->orderBy('name')->get();
        $students = Student::query()->with('user')->get();

        return view('admin.logbooks.index', compact('logbooks', 'companies', 'students', 'search', 'status', 'companyId', 'studentId'));
    }
}
