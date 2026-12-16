<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Evaluation;
use App\Models\Logbook;
use App\Models\Mentor;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PklBusinessWorkflowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_submit_registration_and_admin_can_verify_and_download_document(): void
    {
        Storage::fake('local');
        $this->seed();

        $admin = User::where('email', 'admin@pkl.ac.id')->firstOrFail();
        $nabila = User::where('email', 'mahasiswa4@pkl.ac.id')->firstOrFail();
        $andi = User::where('email', 'mahasiswa1@pkl.ac.id')->firstOrFail();
        $company = Company::where('name', 'PT Sinergi Data Nusantara')->firstOrFail();
        $academicMentor = Mentor::where('nip_or_code', '198204152010011008')->firstOrFail();

        // Nabila submits PKL registration with PDF upload
        $this->actingAs($nabila)->post(route('mahasiswa.registrations.store'), [
            'company_id' => $company->id,
            'title' => 'Pengembangan Pipeline ETL Warehouse',
            'proposal_summary' => 'Otomatisasi ekstraksi dan pembersihan data transaksi.',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(60)->toDateString(),
            'target_logbook_count' => 20,
            'document' => UploadedFile::fake()->create('surat_pengantar.pdf', 150, 'application/pdf'),
        ])->assertRedirect(route('mahasiswa.registrations.index'));

        $registration = Registration::where('student_id', $nabila->student->id)->firstOrFail();
        $this->assertSame(Registration::STATUS_PENDING, $registration->status);
        Storage::disk('local')->assertExists($registration->document_path);

        // Authorized user (owner & admin) can download; unrelated student (Andi) gets 403
        $this->actingAs($nabila)->get(route('registrations.document', $registration))->assertStatus(200);
        $this->actingAs($admin)->get(route('registrations.document', $registration))->assertStatus(200);
        $this->actingAs($andi)->get(route('registrations.document', $registration))->assertForbidden();

        // Admin approves and assigns academic mentor
        $this->actingAs($admin)->post(route('admin.registrations.approve', $registration), [
            'academic_mentor_id' => $academicMentor->id,
            'admin_notes' => 'Disetujui untuk periode semester 6.',
        ])->assertRedirect(route('admin.registrations.show', $registration));

        $this->assertSame(Registration::STATUS_APPROVED, $registration->fresh()->status);
        $this->assertSame($academicMentor->id, $registration->fresh()->academic_mentor_id);

        // Admin rejects Rizky's pending registration
        $rizkyReg = Registration::where('registration_code', 'PKL-2026-0003')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.registrations.reject', $rizkyReg), [
            'admin_notes' => 'Dokumen surat pengantar belum ditandatangani kaprodi.',
        ])->assertRedirect(route('admin.registrations.show', $rizkyReg));

        $this->assertSame(Registration::STATUS_REJECTED, $rizkyReg->fresh()->status);
    }

    public function test_student_logbook_submission_and_mentor_approval_or_revision_workflow(): void
    {
        Storage::fake('local');
        $this->seed();

        $andi = User::where('email', 'mahasiswa1@pkl.ac.id')->firstOrFail();
        $dosen1 = User::where('email', 'dosen1@pkl.ac.id')->firstOrFail();
        $dosen2 = User::where('email', 'dosen2@pkl.ac.id')->firstOrFail();

        // Andi creates a new logbook entry with evidence
        $this->actingAs($andi)->post(route('mahasiswa.logbooks.store'), [
            'activity_date' => now()->toDateString(),
            'activity_title' => 'Integrasi Webhook Notifikasi',
            'description' => 'Menghubungkan event gateway dengan antrean notifikasi.',
            'hours' => 7.5,
            'evidence' => UploadedFile::fake()->create('bukti.png', 120, 'image/png'),
        ])->assertRedirect(route('mahasiswa.logbooks.index'));

        $logbook = Logbook::where('activity_title', 'Integrasi Webhook Notifikasi')->firstOrFail();
        $this->assertSame(Logbook::STATUS_PENDING, $logbook->status);
        Storage::disk('local')->assertExists($logbook->evidence_path);

        // Unassigned mentor (dosen2) cannot review Andi's logbook
        $this->actingAs($dosen2)->patch(route('pembimbing.logbooks.review', $logbook), [
            'status' => Logbook::STATUS_APPROVED,
        ])->assertForbidden();

        // Assigned mentor (dosen1) requests revision
        $this->actingAs($dosen1)->patch(route('pembimbing.logbooks.review', $logbook), [
            'status' => Logbook::STATUS_REVISION,
            'mentor_notes' => 'Tambahkan screenshot hasil uji endpoint.',
        ])->assertRedirect();

        $this->assertSame(Logbook::STATUS_REVISION, $logbook->fresh()->status);

        // Andi updates & resubmits -> resets status to pending
        $this->actingAs($andi)->put(route('mahasiswa.logbooks.update', $logbook), [
            'activity_date' => now()->toDateString(),
            'activity_title' => 'Integrasi Webhook Notifikasi (Revisi)',
            'description' => 'Sudah ditambahkan hasil uji payload webhook.',
            'hours' => 8.0,
        ])->assertRedirect(route('mahasiswa.logbooks.index'));

        $this->assertSame(Logbook::STATUS_PENDING, $logbook->fresh()->status);

        // Assigned mentor approves
        $this->actingAs($dosen1)->patch(route('pembimbing.logbooks.review', $logbook), [
            'status' => Logbook::STATUS_APPROVED,
            'mentor_notes' => 'Revisi diterima.',
        ])->assertRedirect();

        $this->assertSame(Logbook::STATUS_APPROVED, $logbook->fresh()->status);
    }

    public function test_mentor_evaluation_submission_validation_and_history_tracking(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@pkl.ac.id')->firstOrFail();
        $dewiUser = User::where('email', 'mahasiswa2@pkl.ac.id')->firstOrFail();
        $dosen2 = User::where('email', 'dosen2@pkl.ac.id')->firstOrFail(); // assigned to Dewi
        $dosen1 = User::where('email', 'dosen1@pkl.ac.id')->firstOrFail(); // NOT assigned to Dewi
        $mentorKarya = User::where('email', 'mentor.karya@pkl.ac.id')->firstOrFail(); // company mentor for Dewi
        $regDewi = Registration::where('registration_code', 'PKL-2026-0002')->firstOrFail();

        // Unassigned mentor cannot access Dewi's evaluation edit form or submit
        $this->actingAs($dosen1)->get(route('pembimbing.evaluations.edit', $regDewi))->assertForbidden();
        $this->actingAs($dosen1)->put(route('pembimbing.evaluations.upsert', $regDewi), [
            'discipline_score' => 80,
            'technical_score' => 80,
            'communication_score' => 80,
            'report_score' => 80,
        ])->assertForbidden();

        // Score out of range (>100) fails FormRequest validation
        $this->actingAs($dosen2)->put(route('pembimbing.evaluations.upsert', $regDewi), [
            'discipline_score' => 110,
            'technical_score' => 85,
            'communication_score' => 85,
            'report_score' => 85,
        ])->assertSessionHasErrors('discipline_score');

        // Assigned academic mentor submits evaluation
        $this->actingAs($dosen2)->put(route('pembimbing.evaluations.upsert', $regDewi), [
            'discipline_score' => 80,
            'technical_score' => 85,
            'communication_score' => 85,
            'report_score' => 90,
            'notes' => 'Penilaian awal Dewi.',
        ])->assertRedirect(route('pembimbing.evaluations.edit', $regDewi));

        // Update evaluation -> history must record previous_scores before update
        $this->actingAs($dosen2)->put(route('pembimbing.evaluations.upsert', $regDewi), [
            'discipline_score' => 85,
            'technical_score' => 90,
            'communication_score' => 88,
            'report_score' => 92,
            'notes' => 'Pembaruan nilai setelah seminar hasil.',
        ])->assertRedirect(route('pembimbing.evaluations.edit', $regDewi));

        // Assigned company mentor submits evaluation
        $this->actingAs($mentorKarya)->put(route('pembimbing.evaluations.upsert', $regDewi), [
            'discipline_score' => 90,
            'technical_score' => 88,
            'communication_score' => 86,
            'notes' => 'Kinerja di perusahaan sangat baik.',
        ])->assertRedirect(route('pembimbing.evaluations.edit', $regDewi));

        $regDewi->refresh();
        $this->assertNotNull($regDewi->calculateCombinedScore());
        $this->assertCount(2, $regDewi->academicEvaluation->histories);

        // Mahasiswa and Admin can view final scores & history
        $this->actingAs($dewiUser)->get(route('mahasiswa.evaluations.index'))
            ->assertStatus(200)
            ->assertSee('Pembaruan nilai setelah seminar hasil.');

        $this->actingAs($admin)->get(route('admin.evaluations.show', $regDewi))
            ->assertStatus(200)
            ->assertSee('Kinerja di perusahaan sangat baik.');

        // Search/filter check on admin logbooks & evaluations
        $this->actingAs($admin)->get(route('admin.logbooks.index', ['status' => 'approved']))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.evaluations.index', ['q' => '230101002']))->assertStatus(200)->assertSee('Dewi Lestari');
    }
}
