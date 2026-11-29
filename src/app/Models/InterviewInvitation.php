<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterviewInvitation extends Model
{
    protected $fillable = [
        'application_id', 'location', 'meeting_url', 'timezone',
        'scheduled_at',
        'note',
        'status',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    public function getLocalScheduleAttribute(): Carbon
    {
        return Carbon::parse($this->getRawOriginal('scheduled_at'), $this->timezone ?: config('app.timezone'))->setTimezone('Asia/Jakarta');
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
