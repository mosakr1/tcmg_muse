<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InternshipFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_internship_page_has_filter_and_form_dropdowns(): void
    {
        $this->get('/internship')->assertOk()
            // Filter stylesheet carrying the original dropdown classes.
            ->assertSee('site-reference/5881a36c05ec0e3d.css', false)
            ->assertSee('data-internship-select="filter_job"', false)
            ->assertSee('data-internship-select="filter_location"', false)
            ->assertSee('data-internship-select="office"', false)
            ->assertSee('data-internship-select="job"', false)
            ->assertSee('تبحث عن فرصة تدريب في TCMG')
            ->assertSee('المسمى الوظيفى')
            ->assertSee('عرض النتائج')
            ->assertSee('استمارة التدريب')
            ->assertSee('اختر المكتب')
            ->assertSee('اختر الوظيفة')
            ->assertSee('تدريب صيفي')
            ->assertSee('تدريب محامين حديث التخرج')
            ->assertSee('دبى')
            ->assertSee('تشغندو')
            ->assertSee('عمّان')
            ->assertSee('جنين')
            ->assertDontSee('لندن')
            ->assertDontSee('حلب')
            ->assertSee('name="office"', false)
            ->assertSee('name="job"', false)
            ->assertSee('accept=".pdf,.doc,.docx"', false)
            // No inner scroll on the option panels.
            ->assertSee('.tcmg-internship-options{list-style:none;text-align:right;max-height:none;overflow:visible}', false)
            ->assertDontSee('overflow-y:auto', false);
    }

    public function test_internship_application_saves_office_job_and_cv(): void
    {
        Mail::fake();
        Storage::fake('public');

        $this->post('/site-form', [
            'form' => 'طلب تدريب',
            'first_name' => 'اختبار',
            'last_name' => 'متدرب',
            'email' => 'intern@example.test',
            'phone' => '01000000000',
            'office' => 'تشغندو',
            'job' => 'تدريب صيفي',
            'address' => 'القاهرة',
            'howDidYouHearAboutUs' => 'الموقع',
            'cv' => UploadedFile::fake()->create('cv.pdf', 120, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertOk()->assertJsonPath('ok', true);

        $row = DB::table('public_consultations')->latest('id')->first();
        $this->assertNotNull($row);
        $this->assertSame('طلب تدريب', $row->service);
        $this->assertStringContainsString('المكتب: تشغندو', $row->message);
        $this->assertStringContainsString('الوظيفة: تدريب صيفي', $row->message);
        $this->assertStringContainsString('السيرة الذاتية: cvs/', $row->message);
        Storage::disk('public')->assertExists(
            trim(str_replace('السيرة الذاتية: ', '', explode(' (', collect(explode("\n", $row->message))
                ->first(fn ($line) => str_starts_with($line, 'السيرة الذاتية: ')))[0]))
        );
    }

    public function test_internship_application_rejects_unknown_office_job_and_bad_cv(): void
    {
        $this->postJson('/site-form', [
            'form' => 'طلب تدريب',
            'email' => 'intern@example.test',
            'office' => 'لندن',
        ])->assertStatus(422);

        $this->postJson('/site-form', [
            'form' => 'طلب تدريب',
            'email' => 'intern@example.test',
            'job' => 'وظيفة غير موجودة',
        ])->assertStatus(422);

        $this->post('/site-form', [
            'form' => 'طلب تدريب',
            'email' => 'intern@example.test',
            'cv' => UploadedFile::fake()->create('cv.txt', 10, 'text/plain'),
        ], ['Accept' => 'application/json'])->assertStatus(422);

        $this->post('/site-form', [
            'form' => 'طلب تدريب',
            'email' => 'intern@example.test',
            'cv' => UploadedFile::fake()->create('cv.pdf', 16000, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertStatus(422);

        $this->assertSame(0, DB::table('public_consultations')->count());
    }
}
