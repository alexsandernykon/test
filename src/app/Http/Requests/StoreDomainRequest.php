<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDomainRequest extends FormRequest
{
    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            'userId' => ['required', 'integer', 'exists:users,id'],
            'domain' => [
                'required',
                'string',
                'max:255',
                'url',
                Rule::unique('domains', 'domain')
                    ->where(fn ($query) => $query->where('user_id', request()->input('userId'))),
            ],
        ];
    }
}
