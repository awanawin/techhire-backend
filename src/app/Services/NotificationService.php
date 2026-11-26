<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    public static function send(
        int $userId,
        string $type,
        string $message,
        ?string $refType = null,
        ?int $refId = null
    ): Notification {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'message' => $message,
            'ref_type' => $refType,
            'ref_id' => $refId,
        ]);
    }
}
