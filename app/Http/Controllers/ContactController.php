<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    /** Segundos mínimos entre cargar la página y enviar (los bots envían al instante). */
    private const MIN_SECONDS = 3;

    public function store(ContactRequest $request): RedirectResponse
    {
        // Spam: honeypot relleno o envío demasiado rápido → se finge éxito y no se envía nada.
        if ($request->filled('website') || $this->sentTooFast($request->input('loaded_at'))) {
            return $this->back()->with('contact_status', 'sent');
        }

        // El destinatario solo existe en el entorno del servidor (CONTACT_TO), nunca en el código ni en la web.
        $to = config('services.contact.to');

        if (blank($to)) {
            Log::error('Formulario de contacto: CONTACT_TO no está configurado.');

            return $this->back()->withInput()->with('contact_status', 'error');
        }

        try {
            Mail::to($to)->send(new ContactMessage(
                senderName: $request->string('name')->trim()->toString(),
                senderEmail: $request->string('email')->trim()->toString(),
                body: $request->string('message')->trim()->toString(),
            ));
        } catch (Throwable $e) {
            // Solo el tipo de error: nunca datos del remitente ni el contenido del mensaje.
            Log::error('Formulario de contacto: fallo al enviar el email.', ['exception' => $e::class]);

            return $this->back()->withInput()->with('contact_status', 'error');
        }

        return $this->back()->with('contact_status', 'sent');
    }

    private function sentTooFast(?string $token): bool
    {
        if (blank($token)) {
            return true;
        }

        try {
            $loadedAt = (int) Crypt::decryptString($token);
        } catch (Throwable) {
            return true;
        }

        return (time() - $loadedAt) < self::MIN_SECONDS;
    }

    private function back(): RedirectResponse
    {
        return redirect()->to(self::backUrl());
    }

    /**
     * Vuelve a la sección de contacto de la página de origen. Solo se usa la ruta
     * (nunca el host) para evitar redirecciones abiertas con un Referer externo.
     */
    public static function backUrl(): string
    {
        $path = parse_url(url()->previous(), PHP_URL_PATH);

        return url(is_string($path) && $path !== '' ? $path : '/') . '#contacto';
    }
}
