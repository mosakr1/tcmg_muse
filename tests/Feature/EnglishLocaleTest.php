<?php

namespace Tests\Feature;

use Tests\TestCase;

class EnglishLocaleTest extends TestCase
{
    public function test_arabic_home_is_rtl_with_en_switcher_link(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('<html lang="ar" dir="rtl">', false)
            ->assertSee("href=\"/en\">EN</a>", false)
            ->assertSee('من نحن');
    }

    public function test_english_home_is_ltr_with_translated_chrome(): void
    {
        $this->get('/en')->assertOk()
            ->assertSee('<html lang="en" dir="ltr">', false)
            ->assertSee('>About</a>', false)
            ->assertSee('>Services</a>', false)
            ->assertSee('>Practices</a>', false)
            ->assertSee('>Industries</a>', false)
            ->assertSee('>Lawyers</a>', false)
            ->assertSee('>Foreign Investors</a>', false)
            ->assertSee('>Insights</a>', false)
            ->assertSee('>Offices</a>', false)
            ->assertSee('Book a consultation')
            ->assertSee('href="/"', false)
            ->assertSee('css/tcmg-ltr.css', false);
    }

    public function test_switcher_goes_to_same_page_in_other_language(): void
    {
        $this->get('/about-us')->assertOk()->assertSee('href="/en/about-us"', false);
        $this->get('/en/about-us')->assertOk()
            ->assertSee('<html lang="en" dir="ltr">', false)
            ->assertSee('href="/about-us"', false)
            ->assertSee('href="/en/legal-services"', false);
    }

    public function test_english_mirror_pages_do_not_404(): void
    {
        foreach (['/en/legal-services', '/en/practices', '/en/sectors', '/en/our-professionals',
                  '/en/offices', '/en/join-us', '/en/news-insights', '/en/payment',
                  '/en/business-registration', '/en/signup', '/en/password-reset', '/en/login',
                  '/en/post/lawyers-in-egypt', '/en/privacy-policy', '/en/cookies'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_arabic_only_article_under_en_redirects_to_english_counterpart(): void
    {
        $this->get('/en/post/lawyer-in-egypt')->assertRedirect('/en/post/lawyers-in-egypt');
        $this->get('/en/post/establishing-a-company-in-saudi-arabia')->assertRedirect('/en/news-insights');
        $this->get('/post/commercial-lawyer')->assertRedirect('/news-insights');
    }

    public function test_english_post_endpoints_accept_posts(): void
    {
        $this->postJson('/en/site-form', [])->assertStatus(422);
        $this->postJson('/site-form', [])->assertStatus(422);
    }

    public function test_all_english_static_pages_are_200_ltr_with_english_h1(): void
    {
        $pages = [
            '/en' => 'Full-Service Law Firm in Egypt Since 1986',
            '/en/about-us' => 'Timeline of TCMG Journey',
            '/en/legal-services' => 'Legal Services in Egypt for Businesses, Investors &amp; Individuals',
            '/en/practices' => '<h1>Practices</h1>',
            '/en/sectors' => '<h1>Sectors</h1>',
            '/en/our-professionals' => '<h1>Our Professionals</h1>',
            '/en/offices' => 'TCMG International Law Offices Network',
            '/en/legal-advice' => 'Legal Advice in Egypt From Specialized Legal Consultants',
            '/en/ask-a-lawyer' => 'Ask a Lawyer in Egypt',
            '/en/power-of-attorney' => 'Professional Power of Attorney in Egypt',
            '/en/establishing-companies' => 'Company Formation in Egypt',
            '/en/corporate' => 'Corporate Legal Services in Egypt',
            '/en/business-registration' => 'Book a Corporate Legal Consultation',
            '/en/join-us' => 'Start a Successful Legal Journey With TCMG Law Firm',
            '/en/careers' => 'Start Your Legal Career in Egypt with TCMG Law Firm',
            '/en/internship' => 'Legal Internship &amp; Law Training Programs in Egypt',
            '/en/protocol' => 'Building Strategic Protocols: A Golden Opportunity for Success with TCMG',
            '/en/privacy-policy' => 'Privacy Policy &amp; Disclaimer',
            '/en/cookies' => '<h1>Cookies Policy</h1>',
            '/en/subscriptions' => '<h1>Subscription</h1>',
            '/en/news-insights' => 'TCMG Law Firm | Legal Blog',
        ];
        foreach ($pages as $url => $marker) {
            $this->get($url)->assertOk()
                ->assertSee('<html lang="en" dir="ltr">', false)
                ->assertSee($marker, false);
        }
    }

    public function test_foreign_investor_is_404_like_original(): void
    {
        $this->get('/foreign-investor')->assertNotFound();
        $this->get('/en/foreign-investor')->assertNotFound();
    }

    public function test_english_articles_are_200_ltr(): void
    {
        $articles = [
            'arbitration-lawyer-in-egypt' => 'Your Guide to know what Arbitration Lawyer Does',
            'b-ready-2026' => 'B-READY 2026 Project',
            'commercial-lawyer' => 'Commercial Lawyer in Egypt',
            'corporate-lawyer' => 'Corporate Lawyer in Egypt',
            'international-lawyer-in-egypt' => 'International Lawyer in Egypt',
            'lawyers-in-egypt' => 'Lawyer in Egypt: How to Find, Choose and Hire the Right One',
            'mergers-and-acquisition' => 'Mergers &amp; Acquisitions Legal Services in Egypt',
            'tcmg-settlement-misr-travel-sld' => 'TCMG Law Firm Resolves Misr Travel',
        ];
        foreach ($articles as $slug => $marker) {
            $this->get('/en/post/' . $slug)->assertOk()
                ->assertSee('<html lang="en" dir="ltr">', false)
                ->assertSee($marker, false);
        }
    }

    public function test_english_pages_have_no_unrequested_extra_sections(): void
    {
        // 2026-12-25 audit vs original: these sections do not exist on tcmglaw.com/en
        $this->get('/en/offices')->assertOk()
            ->assertDontSee('Why Choose TCMG?', false)
            ->assertDontSee('Client Testimonials', false)
            ->assertDontSee('FAQs About TCMG Offices', false)
            ->assertDontSee('Omar Al-Mutairi', false);
        $this->get('/en')->assertOk()
            ->assertDontSee('Latest legal insights', false);
        $this->get('/en/post/commercial-lawyer')->assertOk()
            ->assertDontSee('How can I book a legal consultation with TCMG?', false);
    }

    public function test_english_professionals_match_original_order_and_people(): void
    {
        $html = $this->get('/en/our-professionals')->assertOk()->getContent();
        $names = ['Omar Abu Daif', 'Mohamed Abu Daif', 'Hisham Mahmoud', 'Khalaf Hussein',
            'Suha Khairy', 'Fawzia Yahya', 'Karam Morris', 'Mayada Mahmoud', 'Aya Mohamed',
            'Ramadan Mohamed', 'Doaa Kandil', 'Ahmed Said', 'Mohamed Said', 'Ahmed Emara', 'Hussam Nour'];
        $pos = -1;
        foreach ($names as $name) {
            $next = strpos($html, 'data-name="' . $name . '"');
            $this->assertNotFalse($next, $name . ' missing');
            $this->assertGreaterThan($pos, $next, $name . ' out of order');
            $pos = $next;
        }
        $this->assertStringNotContainsString('Mohamed Tarek', $html);
        $this->assertStringNotContainsString('Islam Ashraf', $html);
    }

    public function test_english_chrome_has_no_footer_or_cookie_arabic_leftovers(): void
    {
        $this->get('/en')->assertOk()
            ->assertDontSee('>الفروع<', false)
            ->assertSee('>Offices<', false)
            ->assertDontSee('> و <a', false)
            ->assertDontSee("'مطلوب'", false)
            ->assertSee("'Required'", false)
            ->assertDontSee('يرجى إدخال بياناتك أولاً', false);
        // subscriptions Arabic data-values stay entity-encoded (submitted as-is)
        $this->get('/en/subscriptions')->assertOk()
            ->assertSee('data-value="&#1571;&#1587;&#1608;&#1575;&#1602; &#1575;&#1604;&#1605;&#1575;&#1604;"', false);
    }
}
