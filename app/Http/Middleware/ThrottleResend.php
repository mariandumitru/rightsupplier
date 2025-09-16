<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Redis\LimiterTimeoutException;
use Illuminate\Support\Facades\Redis;

class ThrottleResend
{
    /**
     * @throws LimiterTimeoutException
     */
    public function handle(object $job, Closure $next): void
    {
        Redis::throttle('resend:global')
             ->allow(2)
             ->every(1)
             ->block(3)
             ->then(
                 fn() => $next($job),
                 fn() => $job->release(1)
             );
    }
}
