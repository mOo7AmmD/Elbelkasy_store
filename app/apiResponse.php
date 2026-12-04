<?php

namespace App;
use Illuminate\Http\JsonResponse;
trait apiResponse
{
public function apiResponse($data, $message, $status): JsonResponse
{
    return response()->json([
        'data' => $data,
        'message' => $message,
        'status' => $status,
    ], $status);
}
}
