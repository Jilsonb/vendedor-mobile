<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditObserver
{
    public function updating($model)
    {
        AuditLog::create([
            'table_name' => $model->getTable(),
            'record_id' => $model->id,
            'old_values' => $model->getOriginal(),
            'new_values' => $model->getDirty(),
            'changed_by' => Auth::id(),
        ]);
    }
}
