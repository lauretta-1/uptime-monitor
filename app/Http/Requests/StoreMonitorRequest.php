<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMonitorRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'url'            => ['required', 'url', 'max:2048', 'unique:monitors,url'],
            'check_interval' => ['sometimes', 'integer', 'min:1', 'max:60'],
            'threshold'      => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
