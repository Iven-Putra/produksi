<?php

namespace App\Services;

use App\Models\AuditTrail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditTrailService
{
    /**
     * Log a user activity in the database.
     *
     * @param string $activity
     * @param array|null $payload
     * @return void
     */
    public static function log(string $activity, ?array $payload = null): void
    {
        AuditTrail::create([
            'user_id' => Auth::id(),
            'aktivitas' => $activity,
            'ip_address' => Request::ip() ?? '127.0.0.1',
            'payload' => $payload,
        ]);
    }
}
