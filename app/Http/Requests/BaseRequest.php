<?php

namespace App\Http\Requests;

use App\Helper;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class BaseRequest extends FormRequest
{
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            Helper::finalResponse(
                ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                $validator->errors()->all(),
            )
        );
    }
}
