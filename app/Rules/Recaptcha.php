<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class Recaptcha implements ValidationRule
{
    public function __construct(private string $action) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || trim($value) === '') {
            $fail('We could not verify this request. Please try again.');

            return;
        }

        $payload = Http::asForm()
            ->timeout(8)
            ->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret'),
                'response' => $value,
                'remoteip' => request()->ip(),
            ])
            ->json();

        $success = data_get($payload, 'success') === true;
        $score = (float) data_get($payload, 'score', 0);
        $action = (string) data_get($payload, 'action', '');
        $minimum = (float) config('services.recaptcha.min_score', 0.5);

        if (! $success || $score < $minimum || $action !== $this->action) {
            $fail('We could not verify this request. Please try again.');
        }
    }
}
