<?php

namespace App\Jobs;

use App\Models\VisitorLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class LogVisitorActivityJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $visitedAt,
        public ?string $ipAddress,
        public string $userType,
        public ?int $userId,
        public ?string $sessionId,
        public string $method,
        public string $path,
        public string $fullUrl,
        public ?string $routeName,
        public ?string $referrer,
        public string $userAgent,
        public string $deviceType,
        public ?string $browser,
        public ?string $platform,
        public ?string $country,
        public ?string $region,
        public ?string $city,
        public int $statusCode,
        public bool $isBot,
        public bool $isSuspicious
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            VisitorLog::create([
                'visited_at' => $this->visitedAt,
                'ip_address' => $this->ipAddress,
                'user_type' => $this->userType,
                'user_id' => $this->userId,
                'session_id' => $this->sessionId,
                'method' => $this->method,
                'path' => $this->path,
                'full_url' => $this->fullUrl,
                'route_name' => $this->routeName,
                'referrer' => $this->referrer,
                'user_agent' => $this->userAgent,
                'device_type' => $this->deviceType,
                'browser' => $this->browser,
                'platform' => $this->platform,
                'country' => $this->country,
                'region' => $this->region,
                'city' => $this->city,
                'status_code' => $this->statusCode,
                'is_bot' => $this->isBot,
                'is_suspicious' => $this->isSuspicious,
            ]);
        } catch (Throwable $e) {
            // Never break a live request because logging failed (e.g. table not migrated yet).
            report($e);
        }
    }
}
