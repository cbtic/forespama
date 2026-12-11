<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

/**
 * Rejects passwords that contain the application name, the application
 * domain or the username (words of 3+ characters).
 */
class NotContextSpecificWords implements ValidationRule
{
    /** @var array<int, string> */
    protected array $words;

    public function __construct(string $username)
    {
        $url = str_replace(['http://', 'https://', '-', '_', '.com', '.org', '.net', '.pe', '.'], ' ', (string) config('app.url'));
        $text = Str::lower(config('app.name').' '.$url.' '.$username);

        $this->words = array_values(array_filter(
            preg_split('/[\s@]+/', $text) ?: [],
            fn (string $word) => mb_strlen($word) >= 3 && ! in_array($word, ['localhost', 'www', 'http', 'https'], true)
        ));
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = Str::lower((string) $value);

        foreach ($this->words as $word) {
            if (str_contains($value, $word)) {
                $fail(__('La contraseña no puede contener la palabra «:word».', ['word' => $word]));

                return;
            }
        }
    }
}
