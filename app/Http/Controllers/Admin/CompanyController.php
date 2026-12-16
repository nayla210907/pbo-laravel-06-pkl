<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CompanyRequest;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Company::class);

        $search = trim((string) $request->input('q', ''));
        $sector = (string) $request->input('industry_sector', '');
        $status = (string) $request->input('status', '');

        $companies = Company::query()
            ->withActiveRegistrationsCount()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('contact_person', 'like', "%{$search}%")
                        ->orWhere('industry_sector', 'like', "%{$search}%");
                });
            })
            ->when($sector !== '', fn ($q) => $q->where('industry_sector', $sector))
            ->when($status !== '', fn ($q) => $q->where('is_active', $status === 'active'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $sectors = Company::query()->distinct()->orderBy('industry_sector')->pluck('industry_sector');

        return view('admin.companies.index', compact('companies', 'sectors', 'search', 'sector', 'status'));
    }

    public function create(): View
    {
        $this->authorize('create', Company::class);

        return view('admin.companies.create');
    }

    public function store(CompanyRequest $request): RedirectResponse
    {
        $this->authorize('create', Company::class);
        $data = $request->validated();
        $data['is_active'] = (bool) ($data['is_active'] ?? true);

        Company::create($data);

        return redirect()->route('admin.companies.index')->with('status', 'Data perusahaan berhasil ditambahkan.');
    }

    public function show(Company $company): View
    {
        $this->authorize('view', $company);
        $company->load(['mentors.user', 'registrations.student.user']);

        return view('admin.companies.show', compact('company'));
    }

    public function edit(Company $company): View
    {
        $this->authorize('update', $company);

        return view('admin.companies.edit', compact('company'));
    }

    public function update(CompanyRequest $request, Company $company): RedirectResponse
    {
        $this->authorize('update', $company);
        $data = $request->validated();
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        $company->update($data);

        return redirect()->route('admin.companies.index')->with('status', 'Data perusahaan berhasil diperbarui.');
    }

    public function destroy(Company $company): RedirectResponse
    {
        $this->authorize('delete', $company);

        if ($company->activeRegistrations()->exists()) {
            return back()->withErrors(['company' => 'Perusahaan masih memiliki mahasiswa PKL aktif sehingga tidak dapat diarsipkan.']);
        }

        $company->update(['is_active' => false]);
        $company->delete();

        return redirect()->route('admin.companies.index')->with('status', 'Data perusahaan berhasil diarsipkan.');
    }
}
