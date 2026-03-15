<?php

namespace App\Services;

use App\Helper;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

abstract class BaseService
{
    protected function success(
        mixed $data = null,
        string $message = 'Request completed successfully.',
        int $status = Response::HTTP_OK
    ): JsonResponse {
        return Helper::successResponse($data, $message, $status);
    }

    protected function error(
        string $message = 'Something went wrong.',
        mixed $errors = null,
        int $status = Response::HTTP_BAD_REQUEST
    ): JsonResponse {
        return Helper::errorResponse($message, $errors, $status);
    }
}
