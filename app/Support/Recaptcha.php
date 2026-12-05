<?php

namespace App\Support;

use App\Rules\Recaptcha as RecaptchaRule;

class Recaptcha
{
    public static function enabled(): bool
    {
        return filled(config('services.recaptcha.site_key'))
            && filled(config('services.recaptcha.secret'));
    }

    /**
     * @return array<string, list<mixed>>
     */
    public static function rules(string $action): array
    {
        if (! self::enabled()) {
            return [];
        }

        return [
            'g-recaptcha-response' => ['required', 'string', new RecaptchaRule($action)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function messages(): array
    {
        if (! self::enabled()) {
            return [];
        }

        return [
            'g-recaptcha-response.required' => 'We could not verify this request. Please try again.',
        ];
    }
}
