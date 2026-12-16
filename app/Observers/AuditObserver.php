<?php

namespace App\Observers;

use App\Services\AuditService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class AuditObserver
{
    private const IGNORED_ATTRIBUTES = [
        'password',
        'remember_token',
        'updated_at',
        'created_at',
    ];

    public function __construct(
        private readonly AuditService $auditService,
    ) {
    }

    public function created(Model $model): void
    {
        $newValues = Arr::except($model->getAttributes(), self::IGNORED_ATTRIBUTES);

        $this->auditService->log($model, 'created', null, $newValues);
    }

    public function updated(Model $model): void
    {
        $changes = Arr::except($model->getChanges(), self::IGNORED_ATTRIBUTES);

        if ($changes === []) {
            return;
        }

        $oldValues = Arr::only($model->getOriginal(), array_keys($changes));

        $this->auditService->log($model, 'updated', $oldValues, $changes);
    }

    public function deleted(Model $model): void
    {
        $oldValues = Arr::except($model->getOriginal(), self::IGNORED_ATTRIBUTES);

        $this->auditService->log($model, 'deleted', $oldValues, null);
    }
}
