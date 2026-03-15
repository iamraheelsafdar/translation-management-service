<?php

namespace App\Http\Middleware;

use App\DTOs\Logs\RequestLogDTO;
use App\Models\RequestLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class RequestLogsMiddleware
{
    public function handle(Request $request, Closure $next): ResponseAlias
    {
        $startTime = microtime(true);
        $uuid = Str::uuid()->toString();
        $request->attributes->set('request_uuid', $uuid);

        $requestData = $this->filterRequestData($request);
        $requestLog = RequestLog::query()->create((new RequestLogDTO($request, $uuid, $requestData))->toArray());
        $request->attributes->set('request_id', $requestLog->id);

        $response = $next($request);

        $duration = round((microtime(true) - $startTime) * 1000, 2);
        $requestLog->update([
            'response_data' => json_encode($this->getResponseData($response)),
            'status_code' => $response->getStatusCode(),
            'execution_time_ms' => $duration,
        ]);

        return $response;
    }

    private function filterRequestData(Request $request): array
    {
        $data = $request->except([
            'password',
            'password_confirmation',
            'otp',
            'code',
            'pin',
            'api_key',
            'app_secret',
        ]);

        foreach ($request->allFiles() as $key => $file) {
            if (isset($data[$key])) {
                $data[$key] = '[file omitted]';
            }
        }

        return $data;
    }

    private function getResponseData(ResponseAlias $response): array
    {
        if (method_exists($response, 'getContent')) {
            $contentType = (string) $response->headers->get('Content-Type');
            $content = (string) $response->getContent();

            if (! str_starts_with($contentType, 'application/json')) {
                return ['message' => 'Binary or non-JSON response omitted'];
            }

            $decoded = json_decode($content, true);

            return is_array($decoded) ? $decoded : ['raw' => $content];
        }

        return ['message' => 'Non-standard response'];
    }
}
