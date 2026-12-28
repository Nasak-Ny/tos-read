<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

trait HasFixedParent
{
    protected static function preventReassignmentOf(string $key): void
    {
        static::updating(function (Model $model) use ($key): void {
            if ($model->isDirty($key)) {
                throw ValidationException::withMessages([$key => 'The parent cannot be changed.']);
            }
        });
    }
}
