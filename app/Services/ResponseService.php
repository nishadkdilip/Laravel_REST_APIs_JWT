<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class ResponseService
{

    public static function success(string|null $message, string|array|object|null $data,  $code = null )
    {
        return response()->json([
            "status" => true,
            "message" => $message,
            "data" => $data
        ], $code ?? 200);
    }

    public static function error(string|null $message, string|array|null $data, int|null $code)
    {
        return response()->json([
            "status" => false,
            "message" => $message,
            "data" => $data,
        ], $code ?? 401);
    }
    public static function logError(string|null $message, string|array|null $data, string|object|null $error, int|null $code)
    {
        if (env("APP_DEBUG")) {
            Log::error("Error : ", [$message]);
            Log::error([!empty($error) && is_object($error) ? $error->getMessage() . " --> " . $error->getFile() . " At Line: " . $error->getLine() : $error]);
        }
        return response()->json([
            "status" => false,
            "message" => $message,
            "data" => $data,
            "error" => !empty($error) && is_object($error) ? $error->getMessage() . " --> " . $error->getFile() . " At Line: " . $error->getLine() : $error
        ], $code ?? 500);
    }
}
