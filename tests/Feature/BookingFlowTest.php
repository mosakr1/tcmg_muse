<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\BookingCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_vat_is_rounded_up(): void
    {
        $this->assertSame(549, BookingCatalog::totals('phone')['total']);
        $this->assertSame(1099, BookingCatalog::totals('online')['total']);
        $this->assertSame(2199, BookingCatalog::totals('office')['total']);
        $this->assertSame(2199, BookingCatalog::totals('corporate-formation')['total']);
    }

    public function test_new_individual_starts_at_registration_and_cannot_skip(): void
    {
        $this->get('/payment?service=phone&client_type=individual&step=5')
            ->assertOk()->assertSee('تسجيل الدخول')->assertSee('التخصص');
        $this->postJson('/payment/step/specialty', ['specialty' => 'مدني'])
            ->assertStatus(422)->assertJsonPath('next_step', 1);
    }

    public function test_guest_individual_flow_and_information_validation(): void
    {
        $this->assertSame([
            ['مدني', 'القضايا المدنية'],
            ['جنائي', 'قضايا الجنايات'],
            ['مجلس الدولة', 'قضايا مجلس الدولة'],
            ['زواج الأجانب', 'إجراءات زواج الأجانب'],
            ['أسرة', 'قضايا أحوال شخصية'],
            ['جرائم إلكترونية', 'قضايا جرائم الإنترنت'],
            ['عمال', 'قضايا عمال'],
            ['تخصصات أخري', 'تخصص أخر'],
        ], array_map(
            fn (array $specialty) => [$specialty['title'], $specialty['desc']],
            BookingCatalog::SPECIALTIES
        ));
        $this->assertSame('هشام محمود', BookingCatalog::lawyer('online')['name']);
        $this->assertSame(
            'محامي بالاستئناف العالي ومجلس الدولة، مرخص من وزارة العدل لديه خبرة في القانون المدني والجنائي والأموال العامة وقانون الأحوال الشخصية وقضايا العمال في مصر والترافع أمام المحاكم المصرية بخبرة تتجاوز ال ١٢ سنة.',
            BookingCatalog::lawyer('online')['bio']
        );
        $this->assertSame('إختيار التخصص', BookingCatalog::titles('online')[2]);
        $this->get('/payment?service=online&client_type=individual&step=1')->assertOk()
            ->assertSee('تخصصات أخري')->assertDontSee('قانون الأسرة')
            ->assertSee('هشام محمود')->assertDontSee('محمد التميمي')
            ->assertSee('أفراد')->assertSee('مؤسسات وشركات')
            ->assertDontSee('>شخص<', false)->assertDontSee('>شركة<', false)
            ->assertSee('الدفع بالبطاقة الائتمانية أو المحفظة الالكترونية')
            ->assertSee('الدفع عن طريق انستا باي')
            ->assertSee('mastercard')
            ->assertSee('assets/icons/payment/instapay-logo.png')
            ->assertSee('clearBookingFields(document)', false)
            ->assertSee('autocomplete="off"', false)
            ->assertDontSee('>رجوع<', false);
        $this->postJson('/payment/guest', ['email' => ''])->assertStatus(422)
            ->assertJsonPath('errors.email.0', 'مطلوب');
        $this->postJson('/payment/guest', ['email' => 'guest@example.test'])->assertOk()
            ->assertJsonPath('next_step', 2);
        $this->postJson('/payment/step/specialty', ['specialty' => 'أسرة'])->assertOk()
            ->assertJsonPath('next_step', 3);
        $this->postJson('/payment/step/lawyer', ['lawyer' => 'هشام محمود'])->assertOk()
            ->assertJsonPath('next_step', 4);
        $this->postJson('/payment/step/information', [])->assertStatus(422)
            ->assertJsonPath('errors.name.0', 'اسم المستخدم مطلوب')
            ->assertJsonPath('errors.phone.0', 'رقم الهاتف مطلوب')
            ->assertJsonPath('errors.client_category.0', 'نوع الاستشارة مطلوب')
            ->assertJsonPath('errors.topic.0', 'موضوع الاستشارة مطلوب');
        $this->postJson('/payment/step/information', [
            'name' => 'عميل اختبار', 'phone' => '01000000000',
            'client_category' => 'أفراد', 'topic' => 'تفاصيل اختبار', 'newsletter' => 1,
        ])->assertOk()->assertJsonPath('next_step', 5);
        $this->postJson('/payment/confirm', ['payment_method' => 'card'])
            ->assertStatus(422)->assertJsonPath('errors.terms.0', 'يرجى الموافقة على سياسة الخصوصية وشروط الخدمة.');
        $this->postJson('/payment/confirm', ['payment_method' => 'card', 'terms' => 1])
            ->assertOk()->assertJsonPath('ok', true);
        $this->assertDatabaseHas('bookings', [
            'service_key' => 'online', 'service' => 'online', 'specialty' => 'family', 'lawyer' => 'hesham-mahmoud', 'client_type' => 'individual', 'total' => 1099,
            'payment_method' => 'card',
        ]);
    }

    public function test_company_formation_has_four_steps_and_company_fields(): void
    {
        $this->get('/payment?service=corporate-formation&client_type=company&step=1')
            ->assertOk()->assertSee('اختيار المحامي')->assertDontSee('إختيار التخصص');
        $this->postJson('/payment/guest', ['email' => 'company@example.test'])->assertOk();
        $this->postJson('/payment/step/lawyer', ['lawyer' => 'هشام محمود'])->assertOk()
            ->assertJsonPath('next_step', 3);
        $this->postJson('/payment/step/information', [])->assertStatus(422)
            ->assertJsonPath('errors.client_category.0', 'نوع الاستشارة مطلوب');
        $this->postJson('/payment/step/information', [
            'name' => 'مدير اختبار', 'phone' => '01000000000',
            'client_category' => 'مؤسسات وشركات', 'topic' => 'تأسيس شركة', 'newsletter' => 1,
        ])->assertOk()->assertJsonPath('next_step', 4);
        Storage::fake('public');
        $this->postJson('/payment/confirm', ['payment_method' => 'instapay', 'terms' => 1])
            ->assertStatus(422);
        $this->call('POST', '/payment/confirm', ['payment_method' => 'instapay', 'terms' => 1], [], [
            'receipt' => UploadedFile::fake()->image('receipt.jpg'),
        ], ['HTTP_ACCEPT' => 'application/json'])->assertOk();
        $this->assertDatabaseHas('bookings', [
            'service_key' => 'corporate-formation', 'total' => 2199,
        ]);
    }

    public function test_signup_creates_client_without_dashboard_permission_and_returns_to_wizard(): void
    {
        $this->get('/payment?service=office&client_type=individual&step=1')->assertOk();
        $this->post('/signup', [
            'name' => 'عميل جديد', 'email' => 'client@example.test',
            'password' => 'password123', 'password_confirmation' => 'password123',
            'phone' => '01000000000',
        ])->assertRedirect('/payment?service=office&client_type=individual&step=2');
        $user = User::where('email', 'client@example.test')->firstOrFail();
        $this->assertSame('client', $user->role);
        $this->assertFalse($user->canAccessModule('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_email_login_and_password_reset_code(): void
    {
        $user = User::forceCreate([
            'name' => 'عميل', 'username' => 'client_login', 'email' => 'login@example.test',
            'password' => 'password123', 'role' => 'client', 'is_active' => true,
        ]);
        $this->get('/payment?service=phone&client_type=individual&step=1')->assertOk();
        $this->postJson('/payment/login', ['email' => '', 'password' => ''])
            ->assertStatus(422)->assertJsonPath('errors.email.0', 'الرجاء ملء جميع الحقول');
        $this->postJson('/payment/login', ['email' => 'login@example.test', 'password' => 'password123'])
            ->assertOk()->assertJsonPath('next_step', 2);
        $this->post('/logout');

        DB::table('password_reset_tokens')->insert([
            'email' => $user->email, 'token' => Hash::make('123456'), 'created_at' => now(),
        ]);
        $this->postJson('/password-reset/reset', [
            'email' => $user->email, 'code' => '123456',
            'password' => 'newpassword123', 'password_confirmation' => 'newpassword123',
        ])->assertOk()->assertJsonPath('ok', true);
        $this->assertTrue(Hash::check('newpassword123', $user->fresh()->password));
    }

    public function test_corporate_work_form_validation_and_storage(): void
    {
        $this->assertSame([
            'أسواق المال', 'الإندماج والاستحواذ', 'التحكيم التجاري',
            'التطوير العقاري والإنشاءات', 'الخدمات البنكية والمالية',
            'الرعاية الصحية', 'التجزئة والمستهلك', 'التقاضي',
        ], BookingCatalog::BUSINESS_SECTORS);
        $business = $this->get('/business-registration?service=corporate-work&client_type=company')
            ->assertOk()->assertSee('إستشارة أعمال الشركات')->assertSee('عدد الحاضرين')
            ->assertSee('اختر القطاع من القائمة');
        foreach (BookingCatalog::BUSINESS_SECTORS as $sector) {
            $business->assertSee($sector);
        }
        $this->postJson('/business-registration', [])->assertStatus(422)
            ->assertJsonPath('errors.company_name.0', 'مطلوب')
            ->assertJsonPath('errors.sector.0', 'مطلوب')
            ->assertJsonPath('errors.topic.0', 'مطلوب');
        $this->postJson('/business-registration', [
            'company_name' => 'شركة اختبار', 'email' => 'corp@example.test', 'phone' => '01000000000',
            'industry' => 'برمجيات', 'country' => 'مصر', 'sector' => 'أسواق المال',
            'attendees' => '3', 'specialty' => 'قانون شركات', 'how_did_you_hear' => 'بحث',
            'topic' => 'طلب اختبار', 'newsletter' => 1,
        ])->assertOk()->assertJsonPath('ok', true);
        $this->assertDatabaseHas('business_registrations', [
            'company_name' => 'شركة اختبار', 'sector' => 'أسواق المال',
            'service_key' => 'corporate-work',
        ]);
    }

    public function test_cards_and_homepage_cta_links(): void
    {
        $legal = file_get_contents(resource_path('views/public/legal-advice.blade.php'))
            . file_get_contents(lang_path('ar/legal-advice.php'));
        foreach ([
            '/payment?service=phone&client_type=individual&step=1',
            '/payment?service=online&client_type=individual&step=1',
            '/payment?service=office&client_type=individual&step=1',
            '/payment?service=corporate-formation&client_type=company&step=1',
            '/business-registration?service=corporate-work&client_type=company',
            '2999', 'تواصل معنا للحجز', 'احجز استشارتك الآن', 'حلول قانونية شاملة للشركات الكبرى',
        ] as $needle) {
            $this->assertStringContainsString($needle, $legal);
        }
        $home = file_get_contents(resource_path('views/public/home.blade.php'))
            . file_get_contents(lang_path('ar/home.php'));
        $this->assertStringContainsString('/legal-advice#reserve', $home);
        $this->assertStringContainsString('اطلب الآن استشارة', $home);
    }
}
