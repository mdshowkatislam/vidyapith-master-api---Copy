<?php

namespace App\Http\Requests;

use App\Models\UserAccount;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateUserAccountRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('user_account_edit');
    }

    public function rules()
    {
        return [
            // 'username' => [
            //     'string',
            //     'required',
            //     'unique:user_accounts,phone_no,' . request()->route('user_account')->id,
            // ],
            'name' => [
                'string',
                'nullable',
            ],
            // 'pdsid' => [
            //     'string',
            //     'nullable',
            // ],
            // 'suid' => [
            //     'string',
            //     'nullable',
            // ],
            'permission_access_modules.*' => [
                'integer',
            ],
            'permission_access_modules' => [
                'array',
            ],
            // 'user_type_id' => [
            //     'required',
            //     'integer',
            // ],
            // 'eiin' => [
            //     'required',
            //     'integer',
            // ],
        ];
    }
}
