<?php

namespace App\Http\Requests;

use App\apiResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Base Form Request that returns validation errors in the same JSON
 * format as the rest of the API (data / message / status).
 */
abstract class ApiFormRequest extends FormRequest
{
    use apiResponse;

    public function authorize(): bool
    {
        // Access is already restricted by the auth / admin middleware on the routes.
        return true;
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            $this->apiResponse($validator->errors(), 'Validation error', 422)
        );
    }
}
