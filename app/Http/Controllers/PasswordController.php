<?php

namespace App\Http\Controllers;

use App\Services\PasswordGeneratorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PasswordController extends Controller
{
    public function __construct(private readonly PasswordGeneratorService $generator)
    {
    }

    /**
     * Zeigt die besonders einfach bedienbare Web-Oberfläche im Heimnetz.
     */
    public function index(Request $request): View
    {
        $initial = $this->generator->generate(['preset' => 'merkbar']);

        return view('password.index', [
            'initialPassword' => $initial['passwords'][0],
            'baseUrl' => rtrim($request->getSchemeAndHttpHost(), '/'),
            'clientIp' => $request->ip(),
        ]);
    }

    /**
     * REST-API Endpoint (GET & POST): /api/v1/password
     */
    public function apiGenerate(Request $request): JsonResponse
    {
        $result = $this->generator->generate($request->all());

        return response()->json($result, 200, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
        ]);
    }

    /**
     * Einfacher Health-Check für Heimnetz / Flutter-Apps.
     */
    public function health(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'service' => 'Passwort-Generator (Nur Heimnetz)',
            'client_ip' => $request->ip(),
        ]);
    }
}
