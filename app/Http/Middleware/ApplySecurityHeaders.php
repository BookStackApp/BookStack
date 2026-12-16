<?php

namespace BookStack\Http\Middleware;

use BookStack\Util\CspService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ApplySecurityHeaders
{
    public function __construct(
        protected CspService $cspService
    ) {
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        view()->share('cspNonce', $this->cspService->getNonce());
        if ($this->cspService->allowedIFrameHostsConfigured() && !$request->is('api/*')) {
            config()->set('session.same_site', 'none');
        }

        $response = $next($request);

        /** @var Response $response */
        $cspHeader = $this->cspService->getCspHeader();
        $response->headers->set('Content-Security-Policy', $cspHeader, false);
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin', false);

        return $response;
    }
}
