<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

final class AssignRequestId
{
    public const HEADER = 'X-Request-Id';

    public function handle(Request $request, Closure $next): Response
    {
        // BEFORE: keep the caller's id if they sent one, otherwise make a new one.
        $id = $request->headers->get(self::HEADER) ?: (string) Str::uuid();
        $request->headers->set(self::HEADER, $id);

        $response = $next($request); // ← rest of the pipeline + controller

        // AFTER: echo the id back so logs on both sides can be correlated.
        $response->headers->set(self::HEADER, $id);

        return $response;
    }
}
