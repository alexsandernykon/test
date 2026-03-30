<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DomainCheckRequest extends FormRequest
{
    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'enabled' => ['required', 'boolean:0,1'],
            'method' => ['required', 'string'],
            'interval_seconds' => ['required', 'int'],
            'timeout_seconds' => ['required', 'int'],
        ];
    }
}
