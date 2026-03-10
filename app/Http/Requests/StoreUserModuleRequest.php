<?php

namespace App\Http\Requests;

use App\Models\UserModule;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreUserModuleRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('user_module_create');
    }

    public function rules()
    {
        return [
            'name' => [
                'string',
                'nullable',
            ],
            'uid' => [
                'string',
                'nullable',
            ],
            'domain' => [
                'string',
                'nullable',
            ],
        ];
    }
}
