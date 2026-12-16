<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Mentor;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_search_filter_and_archive_students(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@pkl.ac.id')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.students.index', ['q' => '230101001']))
            ->assertStatus(200)
            ->assertSee('Andi Pratama')
            ->assertDontSee('Dewi Lestari');

        $this->actingAs($admin)->post(route('admin.students.store'), [
            'name' => 'Farhan Maulana',
            'email' => 'farhan@pkl.ac.id',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'nim' => '230101099',
            'study_program' => 'Teknik Informatika',
            'faculty' => 'FTI',
            'batch_year' => 2023,
            'semester' => 6,
            'phone' => '081234567890',
        ])->assertRedirect(route('admin.students.index'));

        $student = Student::where('nim', '230101099')->firstOrFail();
        $this->assertSame('Farhan Maulana', $student->user->name);

        $this->actingAs($admin)->get(route('admin.students.show', $student))
            ->assertStatus(200)
            ->assertSee('230101099');

        $this->actingAs($admin)->put(route('admin.students.update', $student), [
            'name' => 'Farhan M.Updated',
            'email' => 'farhan@pkl.ac.id',
            'nim' => '230101099',
            'study_program' => 'Sistem Informasi',
            'batch_year' => 2023,
            'semester' => 7,
            'is_active' => 1,
        ])->assertRedirect(route('admin.students.index'));

        $this->assertSame('Farhan M.Updated', $student->fresh()->user->name);

        $this->actingAs($admin)->delete(route('admin.students.destroy', $student))
            ->assertRedirect(route('admin.students.index'));

        $this->assertSoftDeleted('students', ['id' => $student->id]);
        $this->assertFalse($student->user->fresh()->is_active);
    }

    public function test_admin_can_crud_and_filter_companies(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@pkl.ac.id')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.companies.store'), [
            'name' => 'PT Teknologi Maju Bersama',
            'industry_sector' => 'Fintech',
            'address' => 'Jl. Sudirman No. 1',
            'phone' => '021-99887766',
            'email' => 'hr@tmb.co.id',
            'contact_person' => 'Surya Pratama',
            'quota' => 5,
            'is_active' => 1,
        ])->assertRedirect(route('admin.companies.index'));

        $company = Company::where('name', 'PT Teknologi Maju Bersama')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.companies.index', ['industry_sector' => 'Fintech']))
            ->assertStatus(200)
            ->assertSee('PT Teknologi Maju Bersama');

        $this->actingAs($admin)->put(route('admin.companies.update', $company), [
            'name' => 'PT Teknologi Maju Bersama',
            'industry_sector' => 'Fintech & Cloud',
            'address' => 'Jl. Sudirman No. 2',
            'phone' => '021-99887766',
            'contact_person' => 'Surya Pratama',
            'quota' => 6,
            'is_active' => 1,
        ])->assertRedirect(route('admin.companies.index'));

        $this->assertSame(6, $company->fresh()->quota);

        // Company without active PKL can be archived
        $this->actingAs($admin)->delete(route('admin.companies.destroy', $company))
            ->assertRedirect(route('admin.companies.index'));
        $this->assertSoftDeleted('companies', ['id' => $company->id]);

        // Company with active PKL cannot be archived
        $activeCompany = Company::where('name', 'PT Nusantara Digital Solusi')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.companies.destroy', $activeCompany))
            ->assertSessionHasErrors('company');
    }

    public function test_admin_can_crud_mentors_and_non_admins_are_forbidden(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@pkl.ac.id')->firstOrFail();
        $studentUser = User::where('email', 'mahasiswa1@pkl.ac.id')->firstOrFail();
        $company = Company::where('name', 'PT Sinergi Data Nusantara')->firstOrFail();

        $this->actingAs($studentUser)->get(route('admin.students.index'))->assertForbidden();
        $this->actingAs($studentUser)->get(route('admin.companies.index'))->assertForbidden();
        $this->actingAs($studentUser)->get(route('admin.mentors.index'))->assertForbidden();

        $this->actingAs($admin)->post(route('admin.mentors.store'), [
            'name' => 'Dimas Prasetyo',
            'email' => 'dimas.mentor@pkl.ac.id',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'nip_or_code' => 'CMP-SDN-010',
            'type' => Mentor::TYPE_COMPANY,
            'company_id' => $company->id,
            'expertise' => 'Lead Data Engineer',
            'phone' => '081233334444',
        ])->assertRedirect(route('admin.mentors.index'));

        $mentor = Mentor::where('nip_or_code', 'CMP-SDN-010')->firstOrFail();
        $this->assertSame(User::ROLE_PEMBIMBING, $mentor->user->role);

        $this->actingAs($admin)
            ->get(route('admin.mentors.index', ['type' => 'company', 'company_id' => $company->id]))
            ->assertStatus(200)
            ->assertSee('Dimas Prasetyo');

        $this->actingAs($admin)->delete(route('admin.mentors.destroy', $mentor))
            ->assertRedirect(route('admin.mentors.index'));
        $this->assertSoftDeleted('mentors', ['id' => $mentor->id]);
    }
}
