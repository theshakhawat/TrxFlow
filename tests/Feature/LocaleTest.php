<?php

namespace Tests\Feature;

use App\Models\Merchant;
use App\Models\Payment;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_pages_default_to_english(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Merchant login');
    }

    public function test_choosing_bangla_stores_a_cookie_and_translates_pages(): void
    {
        $this->from(route('login'))
            ->post(route('locale', 'bn'))
            ->assertRedirect(route('login'))
            ->assertCookie('locale', 'bn');

        $this->withCookie('locale', 'bn')
            ->get(route('login'))
            ->assertSee('<html lang="bn">', false)
            ->assertSee('মার্চেন্ট লগইন');
    }

    public function test_unsupported_locales_are_rejected(): void
    {
        $this->post('/locale/fr')->assertNotFound();

        $this->withCookie('locale', 'fr')->get(route('login'))->assertSee('<html lang="en">', false);
    }

    public function test_the_dashboard_is_translated_for_logged_in_merchants(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->withCookie('locale', 'bn')->get(route('dashboard'))
            ->assertOk()
            ->assertSee('সাম্প্রতিক পেমেন্ট');
    }

    public function test_checkout_verification_errors_follow_the_customers_language(): void
    {
        $merchant = Merchant::factory()->create();
        Wallet::factory()->for($merchant)->create();
        $payment = Payment::factory()->for($merchant)->create();

        $this->withCookie('locale', 'bn')
            ->post(route('checkout.verify', $payment->uuid), ['trx_id' => 'UNKNOWN123'])
            ->assertSessionHasErrors(['trx_id' => __('This TrxID has not been received yet. The SMS can take a moment — please wait, this page updates automatically.', [], 'bn')]);
    }

    public function test_public_pages_render_in_bangla(): void
    {
        $merchant = Merchant::factory()->create();
        Wallet::factory()->for($merchant)->create();
        $payment = Payment::factory()->for($merchant)->create();

        $pages = [
            route('home') => 'অটোমেটেড পেমেন্ট গেটওয়ে',
            route('docs') => 'ডেভেলপার ডকুমেন্টেশন',
            route('download') => 'ইনস্টল ও সেটআপ',
            route('register') => 'TrxFlow অ্যাকাউন্ট খুলুন',
            route('checkout.show', $payment->uuid) => 'পেমেন্ট যাচাই করুন',
        ];

        foreach ($pages as $url => $expectedText) {
            $this->withCookie('locale', 'bn')->get($url)->assertOk()->assertSee($expectedText);
        }
    }

    public function test_validation_messages_are_translated(): void
    {
        $this->withCookie('locale', 'bn')
            ->post(route('login'), [])
            ->assertSessionHasErrors(['email' => 'ইমেইল দিতে হবে।']);
    }
}
