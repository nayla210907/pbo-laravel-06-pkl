<?php

namespace Tests\Feature;

use App\Models\Evaluation;
use App\Models\Logbook;
use App\Models\Registration;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_protected_dashboards(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/mahasiswa/dashboard')->assertRedirect(route('login'));
        $this->get('/pembimbing/dashboard')->assertRedirect(route('login'));
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Portal PKL');
    }

    public function test_each_role_logs_in_and_redirects_to_respective_dashboard(): void
    {
        $this->seed();

        $cases = [
            ['email' => 'admin@pkl.ac.id', 'route' => route('admin.dashboard')],
            ['email' => 'mahasiswa1@pkl.ac.id', 'route' => route('mahasiswa.dashboard')],
            ['email' => 'dosen1@pkl.ac.id', 'route' => route('pembimbing.dashboard')],
            ['email' => 'mentor.nusantara@pkl.ac.id', 'route' => route('pembimbing.dashboard')],
        ];

        foreach ($cases as $case) {
            $response = $this->post('/login', [
                'email' => $case['email'],
                'password' => 'password',
            ]);

            $response->assertRedirect($case['route']);
            $this->assertAuthenticated();

            $this->get($case['route'])->assertStatus(200);

            $this->post('/logout')->assertRedirect(route('login'));
            $this->assertGuest();
        }
    }

    public function test_login_fails_with_wrong_password_and_rate_limits_after_five_attempts(): void
    {
        $this->seed();

        for ($i = 0; $i < 5; $i++) {
            $response = $this->post('/login', [
                'email' => 'admin@pkl.ac.id',
                'password' => 'salah-password',
            ]);
            $response->assertSessionHasErrors('email');
            $this->assertGuest();
        }

        $lockedResponse = $this->post('/login', [
            'email' => 'admin@pkl.ac.id',
            'password' => 'password',
        ]);

        $lockedResponse->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan login', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_deactivated_user_cannot_login_or_keep_active_session(): void
    {
        $this->seed();

        $user = User::where('email', 'mahasiswa4@pkl.ac.id')->firstOrFail();
        $user->deactivate();

        $this->post('/login', [
            'email' => 'mahasiswa4@pkl.ac.id',
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Simulate user already logged in before deactivation
        $user->update(['is_active' => true]);
        $this->actingAs($user);
        $user->deactivate();

        $this->get(route('mahasiswa.dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_role_middleware_forbids_cross_role_access(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@pkl.ac.id')->firstOrFail();
        $student = User::where('email', 'mahasiswa1@pkl.ac.id')->firstOrFail();
        $mentor = User::where('email', 'dosen1@pkl.ac.id')->firstOrFail();

        $this->actingAs($student)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($student)->get(route('pembimbing.dashboard'))->assertForbidden();

        $this->actingAs($mentor)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($mentor)->get(route('mahasiswa.dashboard'))->assertForbidden();

        $this->actingAs($admin)->get(route('mahasiswa.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('pembimbing.dashboard'))->assertForbidden();
    }

    public function test_laravel_policies_enforce_student_and_mentor_boundaries(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@pkl.ac.id')->firstOrFail();
        $andiUser = User::where('email', 'mahasiswa1@pkl.ac.id')->firstOrFail();
        $dewiStudent = Student::where('nim', '230101002')->firstOrFail();
        $andiStudent = $andiUser->student;

        $dosen1 = User::where('email', 'dosen1@pkl.ac.id')->firstOrFail(); // assigned to Andi
        $dosen2 = User::where('email', 'dosen2@pkl.ac.id')->firstOrFail(); // assigned to Dewi

        $regAndi = Registration::where('registration_code', 'PKL-2026-0001')->firstOrFail();
        $regDewi = Registration::where('registration_code', 'PKL-2026-0002')->firstOrFail();
        $logbookAndi = $regAndi->logbooks()->firstOrFail();
        $evalAndiAcademic = $regAndi->academicEvaluation;
        $evalAndiCompany = $regAndi->companyEvaluation;

        // Student policy
        $this->assertTrue(Gate::forUser($andiUser)->allows('view', $andiStudent));
        $this->assertFalse(Gate::forUser($andiUser)->allows('view', $dewiStudent));
        $this->assertTrue(Gate::forUser($dosen1)->allows('view', $andiStudent));
        $this->assertFalse(Gate::forUser($dosen1)->allows('view', $dewiStudent));
        $this->assertTrue(Gate::forUser($admin)->allows('create', Student::class));
        $this->assertFalse(Gate::forUser($andiUser)->allows('create', Student::class));

        // Registration policy
        $this->assertTrue(Gate::forUser($andiUser)->allows('view', $regAndi));
        $this->assertFalse(Gate::forUser($andiUser)->allows('view', $regDewi));
        $this->assertTrue(Gate::forUser($dosen1)->allows('view', $regAndi));
        $this->assertFalse(Gate::forUser($dosen1)->allows('view', $regDewi));
        $this->assertTrue(Gate::forUser($admin)->allows('verify', $regDewi));
        $this->assertFalse(Gate::forUser($dosen2)->allows('verify', $regDewi));

        // Logbook policy
        $this->assertTrue(Gate::forUser($andiUser)->allows('create', [Logbook::class, $regAndi]));
        $this->assertFalse(Gate::forUser($andiUser)->allows('create', [Logbook::class, $regDewi]));
        $this->assertTrue(Gate::forUser($dosen1)->allows('review', $logbookAndi));
        $this->assertFalse(Gate::forUser($dosen2)->allows('review', $logbookAndi));

        // Evaluation policy (academic mentor can only update academic evaluation for assigned student)
        $this->assertTrue(Gate::forUser($dosen1)->allows('update', $evalAndiAcademic));
        $this->assertFalse(Gate::forUser($dosen1)->allows('update', $evalAndiCompany));
        $this->assertFalse(Gate::forUser($dosen2)->allows('submitForRegistration', [Evaluation::class, $regAndi]));
        $this->assertTrue(Gate::forUser($dosen2)->allows('submitForRegistration', [Evaluation::class, $regDewi]));
    }
}
