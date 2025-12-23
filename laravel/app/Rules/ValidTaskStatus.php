<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidTaskStatus implements ValidationRule
{
    private $statuses;

    public function __construct()
    {
        $this->statuses = collect(['created', 'finished']);
    }

    /**
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$this->statuses->contains($value)) {
            
            $statuses = '';

            $this->statuses->each(function ($value, $key) use (&$statuses): void {
                $statuses .= ' ' . $value;
            });

            $fail("Not valid task status. Allowed:{$statuses}", null);
        }
    }
}
