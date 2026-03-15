<?php

namespace App;

use Symfony\Component\HttpFoundation\Response as ResponseAlias;
use Illuminate\Http\JsonResponse;
use App\DTOs\Logs\ErrorLogDTO;
use Illuminate\Http\Response;
use App\Models\RequestLog;
use App\Models\ErrorLog;
use Throwable;

class Helper
{
    public static function successResponse(
        mixed $data = null,
        string $message = 'Request completed successfully.',
        int $status = ResponseAlias::HTTP_OK
    ): JsonResponse {
        return self::finalResponse($status, [
            'message' => $message,
            'data' => $data,
        ]);
    }

    public static function errorResponse(
        string $message = 'Something went wrong.',
        mixed $errors = null,
        int $status = ResponseAlias::HTTP_BAD_REQUEST
    ): JsonResponse {
        return self::finalResponse($status, [
            'message' => $message,
            'errors' => $errors,
        ]);
    }

    public static function servicesResponse($headerCode, $body, bool $activity = false): array
    {
        return [
            'header_code' => $headerCode,
            'activity' => $activity,
            'body' => is_array($body) ? $body : (array) $body,
        ];
    }

    public static function handleResponse(callable $serviceMethod, mixed $request): JsonResponse|array
    {
        $response = $serviceMethod($request);

        if (! is_array($response) || ! isset($response['header_code'], $response['body'])) {
            return self::finalResponse(ResponseAlias::HTTP_INTERNAL_SERVER_ERROR, [
                'message' => 'Invalid service response format.',
            ]);
        }

        $activity = $response['activity'] ?? null;
        $requestId = request()->attributes->get('request_id');

        if ($activity !== null && $requestId !== null) {
            RequestLog::query()->where('id', $requestId)->update([
                'activity' => (string) $activity,
                'show_activity' => true,
            ]);
        }

        return self::finalResponse((int) $response['header_code'], $response['body']);
    }

    public static function exceptionResponse(Throwable $exception): array
    {
        $status = method_exists($exception, 'getStatusCode')
            ? (int) $exception->getStatusCode()
            : ResponseAlias::HTTP_INTERNAL_SERVER_ERROR;

        $message = config('app.debug') ? $exception->getMessage() : 'Something went wrong.';

        if ($message === '') {
            $message = 'Something went wrong.';
        }

        try {
            ErrorLog::query()->create((new ErrorLogDTO($exception))->toArray());
        } catch (Throwable) {
            // Do not block main response if error logging fails.
        }

        return self::servicesResponse($status, [
            'message' => $message,
            'errors' => config('app.debug') ? [
                'exception' => class_basename($exception),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ] : null,
        ]);
    }

    public static function finalResponse($headerCode, $body): JsonResponse
    {
        $responseKey = $headerCode >= ResponseAlias::HTTP_BAD_REQUEST ? 'errors' : 'response';
        $finalResponse = [
            'trace_id' => request()->attributes->get('request_uuid'),
            'text' => strtoupper(Response::$statusTexts[$headerCode]),
            $responseKey => (array) $body,
        ];

        return response()->json($finalResponse, $headerCode);
    }
}
