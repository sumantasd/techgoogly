<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'module',
        'description',
        'subject_type',
        'subject_id',
        'metadata',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function record(
        string $action,
        string $module,
        string $description,
        ?Model $subject = null,
        array $metadata = [],
        ?int $userId = null,
        bool $useAuthFallback = true
    ): ?self {
        $req = request();

        $resolvedUserId = $userId ?? ($useAuthFallback ? Auth::id() : null);
        if ($resolvedUserId !== null && !User::whereKey($resolvedUserId)->exists()) {
            $resolvedUserId = null;
        }

        // Never persist sensitive authentication keys in metadata
        $safeMetadata = array_diff_key($metadata, array_flip([
            'password',
            'password_confirmation',
            'current_password',
            'token',
            'api_token',
            'remember_token',
        ]));

        try {
            return static::create([
                'user_id' => $resolvedUserId,
                'action' => $action,
                'module' => $module,
                'description' => $description,
                'subject_type' => $subject ? $subject->getMorphClass() : null,
                'subject_id' => $subject?->getKey(),
                'metadata' => empty($safeMetadata) ? null : $safeMetadata,
                'ip_address' => $req?->ip(),
                'user_agent' => $req ? mb_substr((string) $req->userAgent(), 0, 500) : null,
            ]);
        } catch (\Throwable $e) {
            Log::warning('ActivityLog::record failed safely', [
                'module' => $module,
                'action' => $action,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }
}
