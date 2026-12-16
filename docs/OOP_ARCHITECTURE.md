# Dokumentasi Arsitektur & Penerapan Konsep PBO

Dokumen ini menjelaskan rancangan Pemrograman Berorientasi Objek (PBO) pada **PKL Management System** di namespace `App\Domain\PKL`. Seluruh class domain terintegrasi langsung dengan alur bisnis aplikasi (otorisasi peserta, pendaftaran PKL, pemantauan progres logbook, dan kalkulasi nilai akhir).

---

## 1. Class Diagram

```mermaid
classDiagram
    direction TB

    class Participant {
        <<abstract>>
        #int id
        #string name
        #string email
        -bool active
        +__construct(id, name, email, active)
        +getId() int
        +getName() string
        +getEmail() string
        +isActive() bool
        +activate() void
        +deactivate() void
        +getRoleLabel()* string
        +getCapabilities()* array
        +getProfileSummary() array
    }

    class InternStudent {
        -string nim
        -string studyProgram
        -int batchYear
        -string activeRegistrationStatus
        +fromModel(Student)$ InternStudent
        +canApplyForPkl() bool
        +ensureCanApplyForPkl() void
        +getRoleLabel() string
        +getCapabilities() array
        +getProfileSummary() array
    }

    class Mentor {
        -string nipOrCode
        -string mentorType
        -string companyName
        -array assignedRegistrationIds
        +fromModel(MentorModel)$ Mentor
        +canAccessRegistration(int) bool
        +ensureCanAccessRegistration(int) void
        +getRoleLabel() string
        +getCapabilities() array
        +getProfileSummary() array
    }

    class ParticipantFactory {
        <<final>>
        +fromUser(User)$ Participant
    }

    class EvaluationInterface {
        <<interface>>
        +calculateComponentScore() float
        +getWeight() float
        +getWeightedContribution() float
        +getEvaluatorType() string
        +getScoreBreakdown() array
    }

    class BaseEvaluation {
        <<abstract>>
        #float disciplineScore
        #float technicalScore
        #float communicationScore
        #string notes
        +__construct(discipline, technical, communication, notes)
        +getWeightedContribution()$ final float
    }

    class AcademicEvaluation {
        -float reportScore
        +fromModel(Evaluation)$ AcademicEvaluation
        +calculateComponentScore() float
        +getWeight() float
        +getEvaluatorType() string
        +getScoreBreakdown() array
    }

    class CompanyEvaluation {
        +fromModel(Evaluation)$ CompanyEvaluation
        +calculateComponentScore() float
        +getWeight() float
        +getEvaluatorType() string
        +getScoreBreakdown() array
    }

    class GradePolicy {
        <<final>>
        +convertToGrade(float)$ string
        +convertToPredicate(string)$ string
        +summarize(array)$ array
    }

    class EvaluationDispatcher {
        +__call(method, arguments) mixed
    }

    class MonitorableInterface {
        <<interface>>
        +monitor(Registration) array
    }

    class PklProgressMonitor {
        +monitor(Registration) array
    }

    class EvaluationService {
        +submitOrUpdate(Registration, MentorModel, array, User) Evaluation
    }

    class RegistrationService {
        +submit(Student, Company, array) Registration
        +approve(Registration, User, int, int, string) Registration
    }

    Participant <|-- InternStudent
    Participant <|-- Mentor
    ParticipantFactory ..> InternStudent : creates
    ParticipantFactory ..> Mentor : creates

    EvaluationInterface <|.. BaseEvaluation
    BaseEvaluation <|-- AcademicEvaluation
    BaseEvaluation <|-- CompanyEvaluation
    EvaluationDispatcher ..> AcademicEvaluation : dispatches
    EvaluationDispatcher ..> CompanyEvaluation : dispatches
    GradePolicy ..> EvaluationInterface : aggregates

    MonitorableInterface <|.. PklProgressMonitor
    PklProgressMonitor ..> EvaluationDispatcher : uses
    PklProgressMonitor ..> GradePolicy : uses
    EvaluationService ..> Mentor : authorizes
    EvaluationService ..> EvaluationDispatcher : calculates
    RegistrationService ..> InternStudent : validates
```

---

## 2. Pemetaan Konsep PBO ke Proses Bisnis

| Konsep PBO | Implementasi Class / File | Keterhubungan dengan Proses Bisnis |
|---|---|---|
| **Class & Object** | `InternStudent`, `Mentor`, `AcademicEvaluation`, `CompanyEvaluation`, `PklProgressMonitor`, `EvaluationService`, `RegistrationService` | Setiap entitas dan layanan bisnis direpresentasikan sebagai objek dengan tanggung jawab terpisah. |
| **Encapsulation** | Properti `private`/`protected` + getter/validator pada `Participant`, `InternStudent`, `Mentor`, `BaseEvaluation`, `AcademicEvaluation` | Melindungi status aktif, NIM, daftar mahasiswa bimbingan, serta skor agar tidak dapat diubah ke nilai tidak valid (`< 0` atau `> 100`). |
| **Inheritance** | `InternStudent` & `Mentor` mewarisi `Participant`; `AcademicEvaluation` & `CompanyEvaluation` mewarisi `BaseEvaluation`; seluruh exception mewarisi `PklDomainException` | Menghindari duplikasi validasi nama/email dan validasi skor dasar di berbagai tipe peserta maupun penilai. |
| **Polymorphism** | `ParticipantFactory::fromUser()` mengembalikan `Participant`; `GradePolicy::summarize()` memproses array bertipe `EvaluationInterface` | Dashboard & ringkasan nilai memanggil `getProfileSummary()`, `calculateComponentScore()`, dan `getWeightedContribution()` secara seragam tanpa `if/else` tipe objek yang kaku. |
| **Abstraction** | `abstract class Participant`, `abstract class BaseEvaluation` | Memaksa seluruh turunan mendefinisikan `getRoleLabel()`, `getCapabilities()`, `calculateComponentScore()`, dan `getWeight()`. |
| **Interface** | `EvaluationInterface`, `MonitorableInterface` | Menstandarkan kontrak perhitungan nilai kampus (50%) & perusahaan (50%) serta kontrak pemantauan progres PKL. |
| **Constructor** | `__construct()` pada `Participant`, `InternStudent`, `Mentor`, `BaseEvaluation`, `AcademicEvaluation`, `PklProgressMonitor`, `EvaluationService` | Menjamin *invariant* sejak objek dibuat (validasi email, nama tidak kosong, skor 0–100, serta injeksi dependensi layanan). |
| **Method Overriding** | `InternStudent::getRoleLabel()` & `getProfileSummary()`; `Mentor::getRoleLabel()` & `getProfileSummary()`; `AcademicEvaluation::calculateComponentScore()` vs `CompanyEvaluation::calculateComponentScore()` | Rumus bobot komponen penilaian kampus (melibatkan nilai laporan 30%) berbeda dengan pembimbing perusahaan (fokus kedisiplinan, teknis, komunikasi). |
| **Method Overloading (Alternatif PHP)** | `EvaluationDispatcher::__call()` dengan PHPDoc `@method` | Menerima 3 bentuk pemanggilan `build()` berbeda (dari model `Evaluation`, dari array asosiatif form request, atau dari parameter skalar terpisah). Lihat detail pada Bagian 3. |
| **Access Modifier** | Penggunaan tegas `public`, `protected`, `private`, dan `readonly` di seluruh class domain | `validateScore()` bersifat `protected` (hanya trait/turunan), properti sensitif seperti `reportScore` dan `assignedRegistrationIds` bersifat `private readonly`, API bisnis bersifat `public`. |
| **Static Method** | `InternStudent::fromModel()`, `Mentor::fromModel()`, `ParticipantFactory::fromUser()`, `GradePolicy::convertToGrade()`, `GradePolicy::convertToPredicate()`, `GradePolicy::summarize()`, factory method pada `Exceptions` | Memudahkan konversi model Eloquent ke objek domain serta konversi nilai angka menjadi huruf/predikat tanpa instansiasi berulang. |
| **Final Class & Final Method** | `final class GradePolicy`, `final class ParticipantFactory`, `final public function BaseEvaluation::getWeightedContribution()` | Mencegah perubahan aturan skala predikat kampus (`GradePolicy`) dan memastikan rumus kontribusi bobot tidak dimodifikasi oleh subclass. |
| **Trait** | `ValidatesScoreRange`, `HasFormattedTimestamps` | Membagi ulang logika validasi skor 0–100 dan format tanggal di `BaseEvaluation` dan `PklProgressMonitor` tanpa *multiple inheritance*. |
| **Exception Handling** | `PklDomainException`, `InvalidScoreException`, `QuotaExceededException`, `UnauthorizedMentorException`, `DuplicateRegistrationException` | Menangani pelanggaran aturan bisnis secara eksplisit (kuota penuh, pendaftaran ganda, pembimbing tidak berhak menilai, skor tidak valid). |

---

## 3. Penjelasan Pendekatan Alternatif Method Overloading di PHP

Bahasa PHP **tidak mendukung *method overloading* tradisional** (mendeklarasikan dua method bernama sama dengan jumlah/tipe parameter berbeda seperti di Java). Jika dua method dengan nama sama dideklarasikan dalam satu class PHP, PHP akan menghasilkan *fatal error* `Cannot redeclare ...`.

Pada sistem ini, pendekatan alternatif yang diterapkan adalah **Dynamic Method Dispatch menggunakan Magic Method `__call()` yang dilengkapi anotasi `@method` PHPDoc** pada `App\Domain\PKL\Evaluations\EvaluationDispatcher`:

```php
$dispatcher = new EvaluationDispatcher();

// Bentuk 1: Mengirim objek Eloquent Evaluation yang sudah tersimpan
$eval1 = $dispatcher->build($evaluationModel);

// Bentuk 2: Mengirim tipe penilai + array asosiatif dari Form Request
$eval2 = $dispatcher->build('company', [
    'discipline_score' => 90,
    'technical_score' => 85,
    'communication_score' => 88,
], 'Catatan kinerja');

// Bentuk 3: Mengirim tipe penilai + parameter skalar berurutan
$eval3 = $dispatcher->build('academic', 85, 88, 86, 90, 'Catatan laporan');
```

**Keunggulan pendekatan ini di PHP 8.2:**
1. Satu nama method (`build`) dapat menangani beberapa variasi tanda tangan argumen secara bersih dan terstruktur.
2. Tipe nilai kembalian tetap terjamin melalui kontrak `EvaluationInterface`.
3. Tetap aman secara *runtime*: kombinasi argumen yang tidak sesuai melempar `InvalidArgumentException`, dan pemanggilan nama method selain `build` melempar `BadMethodCallException`.
4. Anotasi `@method` pada docblock tetap memberikan *autocompletion* dan dukungan analisis statis IDE.
