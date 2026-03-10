<?php

namespace App\Http\Requests;

use App\Models\UserPermissionAccessModule;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyUserPermissionAccessModuleRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('user_permission_access_module_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:user_permission_access_modules,id',
        ];
    }
}
