<?php

namespace App\Http\Requests;

use App\Models\UserModule;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyUserModuleRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('user_module_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:user_modules,id',
        ];
    }
}
