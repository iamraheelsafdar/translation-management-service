<?php

namespace App\DTOs\Logs;

use App\DTOs\BaseDTO;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Request;
use Throwable;

class ErrorLogDTO extends BaseDTO
{
    public ?int $request_id;

    public string $message;

    public string $trace;

    public string $file;

    public int $line;

    public string $code;

    public ?string $url;

    public string $input;

    public function __construct(Throwable $exception)
    {
        $input = Request::except(array_keys(Request::allFiles()));
        $input = Arr::except($input, ['password', 'password_confirmation']);

        $this->request_id = request()->attributes->get('request_id');
        $this->message = $exception->getMessage();
        $this->trace = $exception->getTraceAsString();
        $this->file = $exception->getFile();
        $this->line = $exception->getLine();
        $this->code = (string) $exception->getCode();
        $this->url = Request::fullUrl();
        $this->input = json_encode($input) ?: '{}';
    }
}
