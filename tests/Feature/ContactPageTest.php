<?php

namespace Tests\Feature;

use App\Livewire\ContactPage;
use App\Mail\ContactInquiryMail;
use App\Models\PlatformSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_shows_official_email_only_and_hides_helpline_phone(): void
    {
        PlatformSetting::set('contact_phone', '+92-300-9999999');

        $this->get(route('contact'))->assertOk();

        Livewire::test(ContactPage::class)
            ->assertSee('mailto:farzunmir@gmail.com', false)
            ->assertSee('farzunmir@gmail.com')
            ->assertDontSee('Helpline')
            ->assertDontSee('+92-300-9999999');
    }

    public function test_contact_form_saves_message_and_sends_email_to_official_email(): void
    {
        Mail::fake();

        Livewire::test(ContactPage::class)
            ->set('name', 'Ayesha Tariq')
            ->set('email', 'ayesha@example.com')
            ->set('subject', 'Clinic Listing Question')
            ->set('message', 'Hello, I would like to ask about doctor registration.')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true);

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Ayesha Tariq',
            'email' => 'ayesha@example.com',
            'subject' => 'Clinic Listing Question',
        ]);

        Mail::assertSent(ContactInquiryMail::class, function (ContactInquiryMail $mail) {
            return $mail->hasTo('farzunmir@gmail.com')
                && $mail->contactMessage->email === 'ayesha@example.com';
        });
    }
}
