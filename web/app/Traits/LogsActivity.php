<?php

namespace App\Traits;

use App\Models\HistoryLog;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    /**
     * Log activity to histories table
     * 
     * @param string $action Action type: created, updated, deleted, assigned, status_changed, etc.
     * @param string|null $description Optional description
     * @param int|null $projectId Optional project_id
     * @return void
     */
    public function logActivity(string $action, ?string $description = null, ?int $projectId = null): void
    {
        $user = Auth::user();
        
        if (!$user) {
            return;
        }

        // Auto-detect project_id if this model has a project relationship
        if ($projectId === null && method_exists($this, 'project') && $this->project) {
            $projectId = $this->project->project_id;
        }

        // For cards, get project through board
        if ($projectId === null && method_exists($this, 'board') && $this->board) {
            $projectId = $this->board->project_id;
        }

        // Generate description if not provided
        if ($description === null) {
            $modelName = class_basename($this);
            $modelTitle = $this->card_title ?? $this->project_name ?? $this->board_name ?? $this->name ?? "#{$this->getKey()}";
            
            $descriptions = [
                'created' => "{$user->name} created {$modelName}: {$modelTitle}",
                'updated' => "{$user->name} updated {$modelName}: {$modelTitle}",
                'deleted' => "{$user->name} deleted {$modelName}: {$modelTitle}",
                'assigned' => "{$user->name} was assigned to {$modelName}: {$modelTitle}",
                'status_changed' => "{$user->name} changed status of {$modelName}: {$modelTitle}",
            ];
            
            $description = $descriptions[$action] ?? "{$user->name} performed {$action} on {$modelName}: {$modelTitle}";
        }

        HistoryLog::create([
            'user_id' => $user->user_id,
            'project_id' => $projectId,
            'action' => $action,
            'model_type' => get_class($this),
            'model_id' => $this->getKey(),
            'description' => $description,
        ]);
    }

    /**
     * Boot the trait - auto-log on created, updated, deleted
     */
    protected static function bootLogsActivity(): void
    {
        static::created(function ($model) {
            if (method_exists($model, 'shouldLogActivity') && !$model->shouldLogActivity('created')) {
                return;
            }
            $model->logActivity('created');
        });

        static::updated(function ($model) {
            if (method_exists($model, 'shouldLogActivity') && !$model->shouldLogActivity('updated')) {
                return;
            }
            
            // Check if status changed
            if ($model->isDirty('status')) {
                $userName = Auth::check() ? Auth::user()->name : 'System';
                $model->logActivity('status_changed', 
                    $userName . " changed status from {$model->getOriginal('status')} to {$model->status}"
                );
            } else {
                $model->logActivity('updated');
            }
        });

        static::deleted(function ($model) {
            if (method_exists($model, 'shouldLogActivity') && !$model->shouldLogActivity('deleted')) {
                return;
            }
            $model->logActivity('deleted');
        });
    }
}
