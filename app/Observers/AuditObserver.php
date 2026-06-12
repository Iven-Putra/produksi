<?php

namespace App\Observers;

use App\Services\AuditTrailService;
use Illuminate\Database\Eloquent\Model;

class AuditObserver
{
    /**
     * Handle the Model "created" event.
     */
    public function created(Model $model): void
    {
        // Don't log audit trails themselves to avoid infinite loop
        if ($model instanceof \App\Models\AuditTrail) {
            return;
        }

        $className = class_basename($model);
        AuditTrailService::log("Tambah Data {$className} ID: {$model->getKey()}", $model->toArray());
    }

    /**
     * Handle the Model "updated" event.
     */
    public function updated(Model $model): void
    {
        if ($model instanceof \App\Models\AuditTrail) {
            return;
        }

        $className = class_basename($model);
        $dirty = $model->getDirty();
        
        // Remove timestamps to avoid unnecessary noise in audit logs
        unset($dirty['updated_at']);
        
        if (empty($dirty)) {
            return;
        }

        $original = array_intersect_key($model->getOriginal(), $dirty);
        
        AuditTrailService::log("Edit Data {$className} ID: {$model->getKey()}", [
            'sebelum' => $original,
            'sesudah' => $dirty,
        ]);
    }

    /**
     * Handle the Model "deleted" event.
     */
    public function deleted(Model $model): void
    {
        if ($model instanceof \App\Models\AuditTrail) {
            return;
        }

        $className = class_basename($model);
        AuditTrailService::log("Hapus Data {$className} ID: {$model->getKey()}", $model->toArray());
    }
}
