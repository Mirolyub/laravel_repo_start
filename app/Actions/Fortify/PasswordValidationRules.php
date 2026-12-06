<?php

namespace App\Actions\Fortify;

trait PasswordValidationRules
{
    protected function passwordRules(): array
    {
        return ['required', 'string', 'min:10', 'confirmed', 'regex:/[A-Za-z]/', 'regex:/\d/'];
    }
}