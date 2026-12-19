<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CareersFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_careers_page_has_filter_and_form_dropdowns(): void
    {
        $this->get('/careers')->assertOk()
            // Filter stylesheet carrying the original dropdown classes.
            ->assertSee('site-reference/5881a36c05ec0e3d.css', false)
            ->assertSee('data-career-select="filter_job"', false)
            ->assertSee('data-career-select="filter_location"', false)
            ->assertSee('data-career-select="office"', false)
            ->assertSee('data-career-select="job"', false)
            ->assertSee('المسمى الوظيفى')
            ->assertSee('عرض النتائج')
            ->assertSee('اختر المكتب')
            ->assertSee('اختر الوظيفة')
            ->assertSee('مترجم قانوني')
            ->assertSee('تشغندو')
            ->assertSee('name="office"', false)
            ->assertSee('name="job"', false)
            ->assertSee('accept=".pdf,.doc,.docx"', false)
            // No inner scroll on the option panels.
            ->assertSee('.tcmg-career-options{list-style:none;text-align:right;max-height:none;overflow:visible}', false)
            ->assertDontSee('overflow-y:auto', false);
    }

    public function test_careers_application_saves_office_job_and_cv(): void
    {
        Mail::fake();
        Storage::fake('public');

        $this->post('/site-form', [
            'form' => 'التقديم على وظيفة',
            'first_name' => 'اختبار',
            'last_name' => 'متقدم',
            'email' => 'applicant@example.test',
            'phone' => '01000000000',
            'office' => 'الرياض',
            'job' => 'محامي',
            'address' => 'القاهرة',
            'howDidYouHearAboutUs' => 'الموقع',
            'cv' => UploadedFile::fake()->create('cv.pdf', 120, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertOk()->assertJsonPath('ok', true);

        $row = DB::table('public_consultations')->latest('id')->first();
        $this->assertNotNull($row);
        $this->assertSame('التقديم على وظيفة', $row->service);
        $this->assertStringContainsString('المكتب: الرياض', $row->message);
        $this->assertStringContainsString('الوظيفة: محامي', $row->message);
        $this->assertStringContainsString('السيرة الذاتية: cvs/', $row->message);
        Storage::disk('public')->assertExists(
            trim(str_replace('السيرة الذاتية: ', '', explode(' (', collect(explode("\n", $row->message))
                ->first(fn ($line) => str_starts_with($line, 'السيرة الذاتية: ')))[0]))
        );
    }

    public function test_careers_application_rejects_unknown_office_job_and_bad_cv(): void
    {
        $this->postJson('/site-form', [
            'form' => 'التقديم على وظيفة',
            'email' => 'applicant@example.test',
            'office' => 'مدينة غير موجودة',
        ])->assertStatus(422);

        $this->postJson('/site-form', [
            'form' => 'التقديم على وظيفة',
            'email' => 'applicant@example.test',
            'job' => 'وظيفة غير موجودة',
        ])->assertStatus(422);

        $this->post('/site-form', [
            'form' => 'التقديم على وظيفة',
            'email' => 'applicant@example.test',
            'cv' => UploadedFile::fake()->create('cv.txt', 10, 'text/plain'),
        ], ['Accept' => 'application/json'])->assertStatus(422);

        $this->post('/site-form', [
            'form' => 'التقديم على وظيفة',
            'email' => 'applicant@example.test',
            'cv' => UploadedFile::fake()->create('cv.pdf', 16000, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertStatus(422);

        $this->assertSame(0, DB::table('public_consultations')->count());
    }
}
