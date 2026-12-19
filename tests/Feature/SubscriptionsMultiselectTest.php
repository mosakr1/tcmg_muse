<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SubscriptionsMultiselectTest extends TestCase
{
    use RefreshDatabase;

    public function test_subscriptions_page_has_sector_and_practice_multiselects(): void
    {
        $this->get('/subscriptions')->assertOk()
            ->assertSee('إختر القطاعات من القائمة')
            ->assertSee('إختر الممارسات من القائمة')
            ->assertSee('تحديد الكل')
            ->assertSee('الإندماج والاستحواذ')
            ->assertSee('التحكيم التجاري الدولي')
            ->assertSee('الأموال العامة')
            ->assertSee('data-multi="sectors"', false)
            ->assertSee('data-multi="practices"', false)
            // Reference option size comes from the original .page_options
            // classes: no inner scroll and no enlarged option overrides.
            ->assertSee('.tcmg-multi-options{top:calc(100% + 8px);right:0;left:0;width:auto;margin:0;list-style:none;max-height:none;overflow:visible}', false)
            ->assertDontSee('overflow-y:auto', false)
            ->assertDontSee('.tcmg-multi-options li{font-size:', false);
    }

    public function test_subscription_saves_selected_sectors_and_practices(): void
    {
        Mail::fake();

        $this->postJson('/site-form', [
            'form' => 'الاشتراك في القائمة البريدية',
            'first_name' => 'اختبار',
            'last_name' => 'مشترك',
            'email' => 'subscriber@example.test',
            'phone' => '01000000000',
            'city' => 'القاهرة',
            'country' => 'مصر',
            'sectors' => ['الإندماج والاستحواذ', 'التحكيم التجاري'],
            'practices' => ['تأسيس الشركات', 'التقاضي'],
        ])->assertOk()->assertJsonPath('ok', true);

        $row = DB::table('public_consultations')->latest('id')->first();
        $this->assertNotNull($row);
        $this->assertSame('الاشتراك في القائمة البريدية', $row->service);
        $this->assertStringContainsString('القطاعات: الإندماج والاستحواذ، التحكيم التجاري', $row->message);
        $this->assertStringContainsString('الممارسات: تأسيس الشركات، التقاضي', $row->message);
    }

    public function test_subscription_rejects_unknown_sector_or_practice(): void
    {
        $this->postJson('/site-form', [
            'form' => 'الاشتراك في القائمة البريدية',
            'email' => 'subscriber@example.test',
            'sectors' => ['قطاع غير موجود'],
        ])->assertStatus(422);

        $this->postJson('/site-form', [
            'form' => 'الاشتراك في القائمة البريدية',
            'email' => 'subscriber@example.test',
            'practices' => ['ممارسة غير موجودة'],
        ])->assertStatus(422);

        $this->assertSame(0, DB::table('public_consultations')->count());
    }
}
