<?php

namespace App\Http\Requests;

use App\Models\UserPermissionAccessModule;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreUserPermissionAccessModuleRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('user_permission_access_module_create');
    }

    public function rules()
    {
        return [
            'name' => [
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
