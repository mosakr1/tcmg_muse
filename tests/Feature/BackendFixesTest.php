<?php

namespace Tests\Feature;

use App\Mail\SiteNotificationMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** HIGH backend fixes from the 2026-12-19 full review (items 2-8, 11, 12, 15-17, 26). */
class BackendFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_corporate_form_saves_all_fields_with_proper_label(): void
    {
        Mail::fake();
        $this->postJson('/en/site-form', [
            'form' => 'أعمال الشركات',
            'firstName' => 'John', 'lastName' => 'Smith',
            'company' => 'Acme Ltd', 'address' => '1 Nile St',
            'industry' => 'Tech', 'position' => 'CEO',
            'email' => 'john@example.test', 'phone' => '+44 20 7946 0958',
            'legalCase' => 'We need corporate advice please',
        ])->assertOk()->assertJsonPath('ok', true);

        $row = DB::table('public_consultations')->latest('id')->first();
        $this->assertSame('John Smith', $row->name);
        $this->assertSame('أعمال الشركات', $row->service);
        foreach (['الشركة: Acme Ltd', 'عنوان الشركة: 1 Nile St', 'الصناعة / المجال: Tech', 'المنصب: CEO'] as $line) {
            $this->assertStringContainsString($line, $row->message);
        }
    }

    public function test_client_category_saved_on_ask_and_privacy_checkbox_required(): void
    {
        Mail::fake();
        // Without agree -> 422, nothing saved.
        $this->postJson('/site-form', [
            'form' => 'اسأل محامي', 'first_name' => 'أحمد', 'last_name' => 'علي',
            'email' => 'a@example.test', 'phone' => '01000000000',
            'client_category' => 'مؤسسات وشركات', 'question' => str_repeat('سؤال ', 6),
        ])->assertStatus(422)->assertJsonValidationErrors('agree');
        $this->assertSame(0, DB::table('public_consultations')->count());

        $this->postJson('/site-form', [
            'form' => 'اسأل محامي', 'first_name' => 'أحمد', 'last_name' => 'علي',
            'email' => 'a@example.test', 'phone' => '+201000000000', 'agree' => 1,
            'client_category' => 'Institutions & Companies', 'question' => str_repeat('سؤال ', 6),
        ])->assertOk();
        $row = DB::table('public_consultations')->latest('id')->first();
        $this->assertStringContainsString('فئة العميل: مؤسسات وشركات', $row->message);
    }

    public function test_subscription_requires_at_least_one_selection(): void
    {
        Mail::fake();
        $this->postJson('/site-form', [
            'form' => 'الاشتراك في القائمة البريدية', 'agree' => 1,
            'first_name' => 'اختبار', 'email' => 's@example.test', 'phone' => '01000000000',
        ])->assertStatus(422)->assertJsonValidationErrors('sectors');
    }

    public function test_careers_requires_job_and_cv(): void
    {
        Mail::fake();
        Storage::fake('public');
        $base = [
            'form' => 'التقديم على وظيفة', 'agree' => 1,
            'first_name' => 'اختبار', 'email' => 'c@example.test', 'phone' => '01000000000',
        ];
        $this->postJson('/site-form', $base)->assertStatus(422)
            ->assertJsonValidationErrors(['job', 'cv']);
        $this->post('/site-form', $base + [
            'job' => 'محامي',
            'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertOk();
    }

    public function test_business_registration_attendees_numeric_newsletter_column_and_mail(): void
    {
        Mail::fake();
        $payload = [
            'company_name' => 'شركة', 'email' => 'b@example.test', 'phone' => '+971501234567',
            'industry' => 'Tech', 'country' => 'UAE', 'sector' => 'أسواق المال',
            'specialty' => 'قانون', 'how_did_you_hear' => 'بحث', 'topic' => 'موضوع',
            'newsletter' => 1,
        ];
        $this->postJson('/business-registration', $payload + ['attendees' => 'many'])
            ->assertStatus(422)->assertJsonValidationErrors('attendees');
        $this->postJson('/business-registration', $payload + ['attendees' => 4])->assertOk();
        $this->assertDatabaseHas('business_registrations', [
            'num_of_attendance' => '4', 'newsletter' => 1, 'agree_to_privacy' => 0,
        ]);
        Mail::assertSent(SiteNotificationMail::class, 2); // contact + client
    }

    public function test_simulator_lead_requires_email_and_sends_mail_and_allows_resubmit(): void
    {
        Mail::fake();
        $payload = [
            'name' => 'مؤسس', 'phone' => '01000000000',
            'email' => 'f@example.test', 'nationality' => 'مصري', 'summary' => 'ملخص',
        ];
        $this->postJson('/establishing-companies/lead', array_diff_key($payload, ['email' => 1]))
            ->assertStatus(422)->assertJsonValidationErrors('email');
        $this->postJson('/establishing-companies/lead', $payload)->assertOk();
        $this->postJson('/en/establishing-companies/lead', $payload)->assertOk();
        $this->assertSame(2, DB::table('public_consultations')->count());
        Mail::assertSent(SiteNotificationMail::class, 2);
    }

    public function test_booking_consultation_at_future_saved_and_duplicate_confirm_guard(): void
    {
        Mail::fake();
        $this->postJson('/payment/guest', ['email' => 'g@example.test'])->assertOk();
        $this->postJson('/payment/step/lawyer', ['lawyer' => 'هشام محمود']);
        // Switch to office service flow.
        $this->get('/payment?service=office&client_type=individual&step=1')->assertOk();
        $this->postJson('/payment/step/specialty', ['specialty' => 'أسرة'])->assertOk();
        $this->postJson('/payment/step/lawyer', ['lawyer' => 'هشام محمود'])->assertOk();

        $info = [
            'name' => 'عميل', 'phone' => 'not-a-phone',
            'client_category' => 'أفراد', 'topic' => 'abc',
            'consultation_at' => now()->subDay()->format('Y-m-d H:i:s'),
        ];
        $this->postJson('/payment/step/information', $info)->assertStatus(422)
            ->assertJsonValidationErrors(['phone', 'topic', 'consultation_at']);

        $when = now()->addDays(2)->setTime(12, 0);
        $info['phone'] = '+20 100 000 0000';
        $info['topic'] = 'موضوع الاستشارة بالتفصيل';
        $info['consultation_at'] = $when->format('Y-m-d H:i:s');
        $this->postJson('/payment/step/information', $info)->assertOk();

        $first = $this->postJson('/payment/confirm', [
            'payment_method' => 'card', 'terms' => 1, 'idempotency_key' => 'key-1',
        ])->assertOk();
        $second = $this->postJson('/payment/confirm', [
            'payment_method' => 'card', 'terms' => 1, 'idempotency_key' => 'key-1',
        ])->assertOk()->assertJsonPath('duplicate', true);
        $this->assertSame($first->json('id'), $second->json('id'));
        $this->assertSame(1, DB::table('bookings')->count());
        $this->assertDatabaseHas('bookings', [
            'consultation_at' => $when->format('Y-m-d 00:00:00'),
        ]);
        Mail::assertSent(SiteNotificationMail::class, 2); // contact + client
    }

    public function test_signup_phone_format_client_category_saved_and_welcome_mail(): void
    {
        Mail::fake();
        $this->post('/signup', [
            'name' => 'عميل', 'email' => 'bad-phone@example.test',
            'password' => 'password123', 'password_confirmation' => 'password123',
            'phone' => 'abc',
        ])->assertSessionHasErrors('phone');

        $this->post('/signup', [
            'name' => 'عميل', 'email' => 'new@example.test',
            'password' => 'password123', 'password_confirmation' => 'password123',
            'phone' => '+966501234567', 'client_category' => 'Individuals',
        ])->assertRedirect();
        $user = User::where('email', 'new@example.test')->firstOrFail();
        $this->assertSame('أفراد', $user->client_category);
        Mail::assertSent(SiteNotificationMail::class, 1);
    }

    public function test_contact_widget_uses_published_contacts(): void
    {
        $html = file_get_contents(resource_path('views/partials/contact-widget.blade.php'));
        $this->assertStringContainsString('tel:+201276299998', $html);
        $this->assertStringContainsString('https://wa.me/201276299998', $html);
        $this->assertStringContainsString('mailto:contact@tcmglaw.com', $html);
        $this->assertStringNotContainsString('201111133111', $html);
    }

    public function test_layout_site_form_handler_guards_business_and_uses_locale(): void
    {
        $html = file_get_contents(resource_path('views/layouts/public-home-reference.blade.php'));
        $this->assertStringContainsString("form.id === 'businessForm'", $html);
        $this->assertStringContainsString("(EN ? '/en' : '') + '/site-form'", $html);
        $this->assertStringNotContainsString("fetch('/site-form'", $html);
    }
}
