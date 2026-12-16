<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class AuditService
{
    public function log(
        Model $auditable,
        string $event,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?Model $explicitCauser = null,
    ): void {
        try {
            $causer = $explicitCauser ?? $this->resolveCauser();
            $ipAddress = app()->runningInConsole() ? null : request()->ip();

            AuditLog::query()->create([
                'causer_type' => $causer?->getMorphClass(),
                'causer_id' => $causer?->getKey(),
                'auditable_type' => $auditable->getMorphClass(),
                'auditable_id' => $auditable->getKey(),
                'event' => $event,
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'ip_address' => $ipAddress,
            ]);
        } catch (Throwable $e) {
            Log::error('Ошибка записи в журнал аудита: ' . $e->getMessage(), [
                'event' => $event,
                'auditable_type' => $auditable::class,
                'auditable_id' => $auditable->getKey(),
            ]);
        }
    }

    private function resolveCauser(): ?Model
    {
        $user = Auth::guard('sanctum')->user() ?? Auth::guard('admin')->user();

        return $user instanceof Model ? $user : null;
    }
}
