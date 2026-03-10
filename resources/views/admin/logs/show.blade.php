@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.log.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.logs.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.log.fields.id') }}
                        </th>
                        <td>
                            {{ $log->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.log.fields.method') }}
                        </th>
                        <td>
                            {{ $log->method }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.log.fields.models') }}
                        </th>
                        <td>
                            {{ $log->models }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.log.fields.remote_address') }}
                        </th>
                        <td>
                            {{ $log->remote_address }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.log.fields.url') }}
                        </th>
                        <td>
                            {{ $log->url }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.log.fields.headers') }}
                        </th>
                        <td>
                            {{ $log->headers }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.log.fields.body') }}
                        </th>
                        <td>
                            {{ $log->body }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.logs.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection