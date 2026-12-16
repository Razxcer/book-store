<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Override;

#[Fillable([
    'causer_type',
    'causer_id',
    'auditable_type',
    'auditable_id',
    'event',
    'old_values',
    'new_values',
    'ip_address', ])]
class AuditLog extends Model
{
    #[Override]
    protected function casts()
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }

    public function causer(): MorphTo
    {
        return $this->morphTo();
    }

    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }
}
