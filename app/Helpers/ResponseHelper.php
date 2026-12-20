<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

/**
 * The one place that shapes controller responses: JSON for scripts, redirects with a notice for forms.
 */
class ResponseHelper
{
    /**
     * Keys in $data stay at the top level, where the existing scripts read them.
     *
     * @param  array<string, mixed>  $data
     */
    public static function success(array $data = [], int $status = 200): JsonResponse
    {
        return response()->json($data + ['success' => true], $status);
    }

    /**
     * @param  array<string, mixed>  $errors
     */
    public static function error(string $message, int $status = 400, array $errors = []): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message, 'errors' => (object) $errors], $status);
    }

    public static function redirect(string $route, string $message, mixed $parameters = []): RedirectResponse
    {
        return redirect()->route($route, $parameters)->with('status', $message);
    }

    public static function back(string $message): RedirectResponse
    {
        return back()->with('status', $message);
    }
}
