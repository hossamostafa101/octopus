<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Task extends Model
{
    protected $table = 'tasks';

    protected $fillable = [
        'title',
        'description',
        'type',
        'work_type',
        'status',
        'assigned_to',
        'due_date',
        'started_at',
        'completed_at',
        'requires_attachment',
        'related_type',
        'related_id',
        'created_by',
    ];

    protected $casts = [
        'due_date' => 'date',
        'started_at'   => 'datetime',
        'completed_at' => 'datetime',
        'requires_attachment' => 'boolean',
    ];

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Optional: ربط التاسك بأي كيان (Order/Quotation/DailyEntry...)
     */
    public function related(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'related_type', 'related_id');
    }



    public function timelineItems()
    {
        return $this->hasMany(TaskTimelineItem::class)->latest();
    }

    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'entity', 'entity_type', 'entity_id');
    }
    
}