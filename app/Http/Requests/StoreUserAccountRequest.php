<?php

namespace App\Http\Requests;

use App\Models\UserAccount;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreUserAccountRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('user_account_create');
    }

    public function rules()
    {
        return [
            'name' => [
                'string',
                'nullable',
            ],
            'pdsid' => [
                'string',
                'nullable',
            ],
            'suid' => [
                'string',
                'nullable',
            ],
            'permission_access_modules.*' => [
                'integer',
            ],
            'permission_access_modules' => [
                'array',
            ],
            'user_type_id' => [
                'required',
                'integer',
            ],
            'password' => [
                'required'
            ],
        ];
    }
}
