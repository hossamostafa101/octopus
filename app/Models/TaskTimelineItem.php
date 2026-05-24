<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class TaskTimelineItem extends Model
{
    protected $fillable = [
        'task_id',
        'item_type',
        'body',
        'status',
        'required_execution_at',
        'executed_at',
        'created_by',
        'executed_by',
        'related_type',
        'related_id',
    ];

    protected $casts = [
        'required_execution_at' => 'datetime',
        'executed_at'           => 'datetime',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function executor()
    {
        return $this->belongsTo(User::class, 'executed_by');
    }

    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'entity', 'entity_type', 'entity_id');
    }
}