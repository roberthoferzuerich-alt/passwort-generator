<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Stellt sicher, dass der Passwort-Generator und seine REST-API
 * ausschließlich aus dem lokalen Heimnetz (LAN / localhost) erreichbar sind.
 */
class EnsureLocalNetwork
{
    public function handle(Request $request, Closure $next): Response
    {
        $ip = (string) $request->ip();

        if (!self::isPrivateOrLocalIp($ip)) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'status' => 'forbidden',
                    'message' => 'Zugriff verweigert: Dieser Dienst ist nur im lokalen Heimnetz erreichbar.',
                ], 403);
            }

            abort(403, 'Zugriff verweigert: Dieser Passwort-Generator ist nur im lokalen Heimnetz erreichbar.');
        }

        return $next($request);
    }

    public static function isPrivateOrLocalIp(string $ip): bool
    {
        if ($ip === '' || $ip === '127.0.0.1' || $ip === '::1') {
            return true;
        }

        // IPv4-mapped IPv6 (z. B. ::ffff:192.168.1.42)
        if (str_starts_with(strtolower($ip), '::ffff:')) {
            $ip = substr($ip, 7);
        }

        // Gültige IPv4 oder IPv6 prüfen: wenn FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        // fehlschlägt, die IP aber an sich gültig ist, handelt es sich um eine private/lokale IP!
        if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return false;
        }

        $isPublic = filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        ) !== false;

        return !$isPublic;
    }
}
