<?php
namespace Tests\Feature;
use App\Models\User;
use App\Support\BookingCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
class BookingImprovementsTest extends TestCase {
 use RefreshDatabase;
 public function test_english_office_booking_keys_reference_and_confirmation(): void {
  $this->get('/en/payment?service=office&client_type=individual&step=1')->assertOk()->assertSee('Consultation summary');
  $this->postJson('/en/payment/guest',['email'=>'en@example.test'])->assertOk();
  $this->postJson('/en/payment/step/specialty',['specialty'=>'civil'])->assertOk();
  $this->postJson('/en/payment/step/lawyer',['lawyer'=>'hesham-mahmoud'])->assertOk();
  $date=now()->addDays(30)->format('Y-m-d');
  $this->postJson('/en/payment/step/information',['name'=>'Test Client','phone'=>'+201000000000','client_category'=>'individual','topic'=>'Office topic','consultation_at'=>$date])->assertOk();
  $r=$this->postJson('/en/payment/confirm',['payment_method'=>'card','terms'=>1])->assertOk()->assertJsonPath('ok',true);
  $ref=$r->json('reference'); $this->assertMatchesRegularExpression('/^TCMG-[A-Z0-9]{6}$/',$ref);
  $this->assertDatabaseHas('bookings',['reference'=>$ref,'service'=>'office','specialty'=>'civil','lawyer'=>'hesham-mahmoud','client_type'=>'individual']);
  $this->get('/en/payment/confirmation')->assertOk()->assertSee($ref)->assertSee('Office consultation')->assertSee('Hesham Mahmoud')->assertSee(date('d/m/Y',strtotime($date)))->assertSee('VAT (10%)');
 }
 public function test_legacy_labels_and_channel_detection(): void {
  $this->assertSame('Office consultation',BookingCatalog::serviceLabel('استشارة مكتبية','en'));
  $this->assertTrue(BookingCatalog::isOffice('استشارة مكتبية'));
  $this->assertTrue(BookingCatalog::isOffice('office'));
  $this->assertSame('07/04/2027',BookingCatalog::formatDate('2027-04-07 13:00:00'));
 }
}
