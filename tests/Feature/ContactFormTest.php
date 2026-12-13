<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private const RECIPIENT = 'destinatario-privado@example.test';

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.contact.to' => self::RECIPIENT]);
        Mail::fake();
    }

    /** @return array<string, string> */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name'      => 'Ana López',
            'email'     => 'ana@example.com',
            'message'   => 'Hola, me interesa hablar sobre un proyecto.',
            'privacy'   => '1',
            'website'   => '',
            'loaded_at' => Crypt::encryptString((string) (time() - 10)),
        ], $overrides);
    }

    public function test_valid_message_is_sent_to_private_recipient(): void
    {
        $this->from('/')->post('/contacto', $this->validPayload())
            ->assertRedirect(url('/') . '#contacto')
            ->assertSessionHas('contact_status', 'sent');

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail) {
            return $mail->hasTo(self::RECIPIENT)
                && $mail->hasReplyTo('ana@example.com')
                && $mail->body === 'Hola, me interesa hablar sobre un proyecto.';
        });
    }

    public function test_redirect_stays_on_this_site_even_with_external_referer(): void
    {
        $this->from('https://evil.example/phish?x=1')->post('/contacto', $this->validPayload())
            ->assertRedirect(url('/phish') . '#contacto');
    }

    public function test_privacy_consent_is_required(): void
    {
        $this->from('/')->post('/contacto', $this->validPayload(['privacy' => '']))
            ->assertSessionHasErrors('privacy');

        Mail::assertNothingSent();
    }

    public function test_invalid_fields_are_rejected(): void
    {
        $this->from('/')->post('/contacto', $this->validPayload(['email' => 'no-es-email', 'message' => 'corto']))
            ->assertSessionHasErrors(['email', 'message']);

        Mail::assertNothingSent();
    }

    public function test_honeypot_silently_discards_spam(): void
    {
        $this->from('/')->post('/contacto', $this->validPayload(['website' => 'http://spam.example']))
            ->assertSessionHas('contact_status', 'sent');

        Mail::assertNothingSent();
    }

    public function test_too_fast_submission_is_discarded(): void
    {
        $this->from('/')->post('/contacto', $this->validPayload(['loaded_at' => Crypt::encryptString((string) time())]))
            ->assertSessionHas('contact_status', 'sent');

        Mail::assertNothingSent();
    }

    public function test_missing_recipient_shows_error_and_sends_nothing(): void
    {
        config(['services.contact.to' => null]);

        $this->from('/')->post('/contacto', $this->validPayload())
            ->assertSessionHas('contact_status', 'error');

        Mail::assertNothingSent();
    }

    public function test_submissions_are_rate_limited(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->from('/')->post('/contacto', $this->validPayload())->assertSessionHas('contact_status', 'sent');
        }

        $this->from('/')->post('/contacto', $this->validPayload())
            ->assertRedirect(url('/') . '#contacto')
            ->assertSessionHas('contact_status', 'throttled');

        Mail::assertSentCount(3);
    }

    public function test_pages_do_not_expose_phone_or_email(): void
    {
        foreach (['/', '/proyectos', '/privacidad'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();

            $this->assertStringNotContainsString(self::RECIPIENT, $html);
            $this->assertStringNotContainsString('mailto:', $html);
            $this->assertStringNotContainsString('tel:', $html);
            $this->assertStringNotContainsString('677', $html);
            $this->assertStringContainsString('action="' . url('/contacto') . '"', $html);
        }
    }

    public function test_pages_do_not_load_third_party_assets(): void
    {
        $html = $this->get('/')->getContent();

        foreach (['fonts.googleapis.com', 'fonts.gstatic.com', 'cdn.tailwindcss.com', 'unpkg.com'] as $host) {
            $this->assertStringNotContainsString($host, $html);
        }
    }
}
