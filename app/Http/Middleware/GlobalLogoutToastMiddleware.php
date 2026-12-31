<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class GlobalLogoutToastMiddleware
{
    /**
     * Automatically inject the flagship Logout Toast on any HTML page
     * immediately after a user logs out from any portal/role.
     */
    public function handle(Request $request, Closure $next): SymfonyResponse
    {
        $response = $next($request);

        if (! $request->hasSession()) {
            return $response;
        }

        $toastData = $request->session()->get('logout_toast');
        if (! $toastData) {
            return $response;
        }

        if (! method_exists($response, 'getContent') || ! method_exists($response, 'setContent')) {
            return $response;
        }

        if ($request->is('api/*') || $request->expectsJson() || $response->isRedirection()) {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');
        if ($contentType !== '' && ! str_contains($contentType, 'text/html')) {
            return $response;
        }

        $content = $response->getContent();
        if (! is_string($content) || empty($content) || ! str_contains($content, '</body>')) {
            return $response;
        }

        if (str_contains($content, 'id="hfaGlobalLogoutToast"')) {
            return $response;
        }

        try {
            $html = view('partials.global-logout-toast', [
                'logoutToast' => is_array($toastData) ? $toastData : ['message' => (string) $toastData],
            ])->render();

            $bodyPos = strripos($content, '</body>');
            if ($bodyPos !== false) {
                $content = substr_replace($content, $html . "\n</body>", $bodyPos, strlen('</body>'));
                $response->setContent($content);
                $response->headers->remove('Content-Length');
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return $response;
    }
}
