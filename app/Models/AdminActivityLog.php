<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'campus_id',
        'action',
        'details',
        'ip_address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    public static function record(string $action, ?string $details = null, ?int $campusId = null, ?Request $request = null): void
    {
        try {
            static::create([
                'user_id' => Auth::id(),
                'campus_id' => $campusId,
                'action' => $action,
                'details' => $details,
                'ip_address' => $request?->ip() ?? request()?->ip(),
            ]);
        } catch (\Throwable $e) {
            // Never fail a request if audit logging fails
        }
    }
}
