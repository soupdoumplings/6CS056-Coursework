<?php

namespace App\Http\Controllers;

use App\Services\ArtInstitute;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

class ArtworkController extends Controller
{
    public function search(Request $request, ArtInstitute $museum): JsonResponse
    {
        $validated = $request->validate(['q' => ['required', 'string', 'min:2', 'max:100']]);

        try {
            return response()->json(['data' => $museum->search(trim($validated['q']))]);
        } catch (ConnectionException|RequestException|\RuntimeException $e) {
            report($e);
            return response()->json(['message' => 'The museum is temporarily unavailable.'], 503);
        }
    }
}
