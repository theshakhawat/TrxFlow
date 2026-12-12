<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $urlRule = config('trxflow.enforce_https') ? 'url:https' : 'url:http,https';

        return [
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:1', 'max:1000000'],
            'order_id' => ['required', 'string', 'max:100'],
            'webhook_url' => ['required', 'string', 'max:255', $urlRule],
            'redirect_url' => ['required', 'string', 'max:255', $urlRule],
            'metadata' => ['nullable', 'array', 'max:20'],
        ];
    }
}
