<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use ReCaptcha\ReCaptcha as BaseReCaptcha;

class Recaptcha implements ValidationRule
{
    public string $action;

    public function __construct(string $action)
    {
        $this->action = $action;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Pass in test and local
        if (app()->runningUnitTests() || app()->isLocal()) {
            return;
        }

        // Validate reCAPTCHA
        $recaptcha = new BaseReCaptcha(config('custom.services.recaptcha.secret_key'));
        $response = $recaptcha
            ->setExpectedAction($this->action)
            ->setScoreThreshold(0.5)
            ->verify($value);

        if (! $response->isSuccess()) {
            $fail('reCAPTCHA failed. Please submit again after a few seconds.');
        }
    }
}
