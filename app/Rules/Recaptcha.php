<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Vérifie côté serveur la réponse reCAPTCHA v2 auprès de Google.
 * La clé secrète vient de .env (RECAPTCHA_SECRET_KEY) : elle n'est jamais envoyée au navigateur.
 */
class Recaptcha implements ValidationRule
{
    private const URL_VERIFICATION = 'https://www.google.com/recaptcha/api/siteverify';

    public function __construct(private ?string $adresseIp = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $secret = config('services.recaptcha.secret_key');

        if (! is_string($value) || $value === '' || empty($secret)) {
            $fail(__('app.auth.recaptcha_invalide'));
            return;
        }

        try {
            $reponse = Http::asForm()->timeout(10)->post(self::URL_VERIFICATION, [
                'secret' => $secret,
                'response' => $value,
                'remoteip' => $this->adresseIp,
            ]);
        } catch (Throwable $erreur) {
            // Google injoignable : par prudence, on refuse l'inscription.
            Log::warning('Vérification reCAPTCHA impossible : ' . $erreur->getMessage());
            $fail(__('app.auth.recaptcha_invalide'));
            return;
        }

        if (! $reponse->successful() || $reponse->json('success') !== true) {
            $fail(__('app.auth.recaptcha_invalide'));
        }
    }
}
