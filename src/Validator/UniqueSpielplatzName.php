<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
class UniqueSpielplatzName extends Constraint
{
    public string $message = 'The playground name "{{ value }}" is already in use.';
}
