<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait JsonResponseTrait
{
    public function jsonOrNotFound($data): JsonResponse {
        if ($data) {
            return response()->json($data);
        }
        return response()->json([], 404);
    }
}
