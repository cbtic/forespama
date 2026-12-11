<?php

namespace App\Rules;

use Illuminate\Validation\Rules\Password;

/**
 * Password validation rules for login, registration and password changes.
 *
 * Replaces langleyfoxall/laravel-nist-password-rules (its latest release
 * cannot be installed on Laravel 13). Same public API, built on Laravel's
 * native Password rule:
 *  - at least 8 characters,
 *  - not found in known data breaches (Have I Been Pwned, k-anonymity API),
 *  - must not contain the application name, its domain or the username.
 */
abstract class PasswordRules
{
    public static function register($username, $requireConfirmation = true): array
    {
        $rules = ['required', 'string', 'min:8'];

        if ($requireConfirmation) {
            $rules[] = 'confirmed';
        }

        return array_merge($rules, [
            Password::min(8)->uncompromised(),
            new NotContextSpecificWords((string) $username),
        ]);
    }

    public static function changePassword($username, $oldPassword = null): array
    {
        $rules = self::register($username);

        if ($oldPassword) {
            $rules[] = 'different:'.$oldPassword;
        }

        return $rules;
    }

    public static function optionallyChangePassword($username, $oldPassword = null): array
    {
        $rules = array_merge(self::changePassword($username, $oldPassword), ['nullable']);

        return array_values(array_filter($rules, fn ($rule) => $rule !== 'required'));
    }

    public static function login(): array
    {
        return ['required', 'string'];
    }
}
