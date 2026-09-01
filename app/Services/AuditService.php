<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class AuditService
{
    public function log(string $actionType, string $modelType, ?int $modelId, string $description, array $oldValues = [], array $newValues = [], ?int $userId = null): AuditLog
    {
        return AuditLog::create([
            'user_id' => $userId ?? auth()->id(),
            'action_type' => $actionType,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'description' => $description,
            'old_values' => ! empty($oldValues) ? $oldValues : null,
            'new_values' => ! empty($newValues) ? $newValues : null,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    public function logFinancialEvent(string $action, string $modelType, int $modelId, array $oldValues, array $newValues): AuditLog
    {
        return $this->log($action, $modelType, $modelId, "Financial action: {$action} on {$modelType}#{$modelId}", $oldValues, $newValues);
    }

    public function logUserEvent(int $userId, string $action, string $description): AuditLog
    {
        return $this->log($action, 'User', $userId, $description);
    }
}
