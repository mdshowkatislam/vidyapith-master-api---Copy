@extends('layouts.admin')
@section('content')
    @can('user_account_create')
        <div style="margin-bottom: 10px;" class="row">
            <div class="col-lg-12">
                <a class="btn btn-success" href="{{ route('admin.user-accounts.create') }}">
                    {{ trans('global.add') }} {{ trans('cruds.userAccount.title_singular') }}
                </a>
            </div>
        </div>
    @endcan
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-8">
                    {{ trans('cruds.userAccount.title_singular') }} {{ trans('global.list') }}
                </div>
                <div class="col-md-3">
                    <div class="float-right">
                        <form class="form-inline" method="get"
                            action="{{ route(@$route_user_accounts ?? 'admin.user-accounts.index') }}"
                            enctype="multipart/form-data">
                            <div class="input-group">
                                <div class="form-outline">
                                    <input type="search" class="form-control" name="search" value="{{ @$search }}"
                                        class="form-control" placeholder="Search..." />
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-1">
                    Total : {{ $userAccounts->total() }}
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class=" table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>
                                {{ trans('cruds.userAccount.fields.caid') }}
                            </th>
                            <th>
                                {{ trans('cruds.userAccount.fields.eiin') }}
                            </th>
                            <th>
                                {{ trans('cruds.userAccount.fields.name') }}
                            </th>
                            <th>
                                {{ trans('cruds.userAccount.fields.email') }}
                            </th>
                            <th>
                                {{ trans('cruds.userAccount.fields.phone_no') }}
                            </th>
                            <th>
                                {{ trans('cruds.userAccount.fields.pdsid') }}/Index No
                            </th>
                            <th>
                                {{ trans('cruds.userAccount.fields.suid') }}
                            </th>
                            <th>
                                {{ trans('cruds.userAccount.fields.user_type') }}
                            </th>
                            <th>
                                {{ trans('cruds.userType.fields.code') }}
                            </th>
                            <th>
                                {{ trans('cruds.userAccount.fields.login_allowed') }}
                            </th>
                            <th>
                                {{ trans('cruds.userAccount.fields.permission_access_modules') }}
                            </th>
                            <th>
                                Role
                            </th>
                            <th>
                                &nbsp;
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($userAccounts as $key => $userAccount)
                            <tr data-entry-id="{{ $userAccount->id }}">
                                <td>
                                    {{ $userAccount->caid ?? '' }}
                                </td>
                                <td>
                                    {{ @$userAccount->institute->name }} <br>( {{ $userAccount->eiin ?? '' }} )
                                </td>
                                <td>
                                    {{ $userAccount->name ?? '' }}
                                </td>
                                <td>
                                    {{ $userAccount->email ?? '' }}
                                </td>
                                <td>
                                    {{ $userAccount->phone_no ?? '' }}
                                </td>
                                <td>
                                    {{ $userAccount->pdsid ?? '' }}
                                    {{ $userAccount->index_no ?? '' }}
                                </td>
                                <td>
                                    {{ $userAccount->suid ?? '' }}
                                </td>
                                <td>
                                    {{ $userAccount->user_type->name ?? '' }}
                                </td>
                                <td>
                                    {{ $userAccount->user_type->code ?? '' }}
                                </td>
                                <td>
                                    {{ App\Models\UserAccount::LOGIN_ALLOWED_RADIO[$userAccount->login_allowed] ?? '' }}
                                </td>
                                <td>
                                    @foreach ($userAccount->permission_access_modules as $key => $item)
                                        <span class="badge badge-info">{{ $item->name }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    <!-- @if ($userAccount->role)
                                        <span class="badge badge-info">
                                            {{ App\Models\UserAccount::ROLE_TYPE_SELECT[$userAccount->role] ?? '' }}
                                        </span>
                                    @endif -->

                                    @foreach($userAccount->roles as $key => $item)
                                        <span class="badge badge-info">{{ $item->title }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @can('user_account_show')
                                        <a class="btn btn-xs btn-primary"
                                            href="{{ route('admin.user-accounts.show', $userAccount->id) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan

                                    @can('user_account_edit')
                                        <a class="btn btn-xs btn-info"
                                            href="{{ route('admin.user-accounts.edit', $userAccount->id) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan

                                    @can('user_account_delete')
                                        <form action="{{ route('admin.user-accounts.destroy', $userAccount->id) }}"
                                            method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');"
                                            style="display: inline-block;">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                            <input type="submit" class="btn btn-xs btn-danger"
                                                value="{{ trans('global.delete') }}">
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div>
                    <div class="np-pagination-section d-flex justify-content-end align-items-center">
                        <div class="np-select-page-number d-flex align-items-center">
                            {{ $userAccounts->appends(['search' => @$search])->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    @parent
    <script>
        $(function() {
            let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
            @can('user_account_delete')
                let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
                let deleteButton = {
                    text: deleteButtonTrans,
                    url: "{{ route('admin.user-accounts.massDestroy') }}",
                    className: 'btn-danger',
                    action: function(e, dt, node, config) {
                        var ids = $.map(dt.rows({
                            selected: true
                        }).nodes(), function(entry) {
                            return $(entry).data('entry-id')
                        });

                        if (ids.length === 0) {
                            alert('{{ trans('global.datatables.zero_selected') }}')

                            return
                        }

                        if (confirm('{{ trans('global.areYouSure') }}')) {
                            $.ajax({
                                    headers: {
                                        'x-csrf-token': _token
                                    },
                                    method: 'POST',
                                    url: config.url,
                                    data: {
                                        ids: ids,
                                        _method: 'DELETE'
                                    }
                                })
                                .done(function() {
                                    location.reload()
                                })
                        }
                    }
                }
                dtButtons.push(deleteButton)
            @endcan

            $.extend(true, $.fn.dataTable.defaults, {
                orderCellsTop: true,
                order: [
                    [1, 'desc']
                ],
                pageLength: 100,
            });
            let table = $('.datatable-UserAccount:not(.ajaxTable)').DataTable({
                buttons: dtButtons
            })
            $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e) {
                $($.fn.dataTable.tables(true)).DataTable()
                    .columns.adjust();
            });

        })
    </script>
@endsection
