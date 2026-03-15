<?php

namespace App\DTOs\Logs;

use App\DTOs\BaseDTO;
use Illuminate\Http\Request;

class RequestLogDTO extends BaseDTO
{
    public ?int $user_id;

    public string $uuid;

    public ?string $user_name;

    public ?string $user_email;

    public ?string $ip;

    public ?string $device;

    public ?string $platform;

    public ?string $platform_version;

    public ?string $browser;

    public ?string $browser_version;

    public bool $is_mobile;

    public bool $is_desktop;

    public string $method;

    public string $url;

    public string $request_data;

    public function __construct(Request $request, string $uuid, array $requestData)
    {
        $userAgent = (string) $request->userAgent();
        $user = auth('api')->user();

        $this->user_id = $user?->id;
        $this->uuid = $uuid;
        $this->user_name = $user?->name;
        $this->user_email = $user?->email;
        $this->ip = $request->ip();
        $this->device = $userAgent !== '' ? $userAgent : null;
        $this->platform = $request->header('sec-ch-ua-platform');
        $this->platform_version = null;
        $this->browser = $request->header('sec-ch-ua');
        $this->browser_version = null;
        $this->is_mobile = str_contains(strtolower($userAgent), 'mobile');
        $this->is_desktop = ! $this->is_mobile;
        $this->method = $request->method();
        $this->url = $request->fullUrl();
        $this->request_data = json_encode($requestData) ?: '{}';
    }
}
