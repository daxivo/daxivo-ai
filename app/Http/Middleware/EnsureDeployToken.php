<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDeployToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) config('daxivo.deploy_token', '');
        $provided = (string) ($request->query('token') ?? $request->input('token') ?? $request->header('X-Deploy-Token') ?? '');

        if ($expected === '' || $provided === '' || ! hash_equals($expected, $provided)) {
            abort(403, 'Invalid or missing deploy token.');
        }

        return $next($request);
    }
}
