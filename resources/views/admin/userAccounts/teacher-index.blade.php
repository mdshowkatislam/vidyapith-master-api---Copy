@extends('layouts.admin')
@section('content')
    @can('user_account_send_access')
        <div style="margin-bottom: 10px;" class="row">
            <div class="col-lg-12">
                <form method="POST" action="{{ route('admin.user_send_sms') }}" enctype="multipart/form-data">
                    @csrf

                    <button class="btn btn-success" type="submit">
                        Sms Send
                    </button>
                </form>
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
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.teacher_send_sms_list') }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="district_id" class="form-label">District</label>
                            <select class="" aria-label="" name="district_id" id="district_id" style="width: 300px; height: 37px;">
                                <option value="">Please Select</option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district->uid }}"> {{ @$district->district_name_bn }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div style="margin-top: 30px;">
                            <button type="submit" class="btn btn-primary">Search</button>
                        </div>
                    </div>
                </div>
            </form>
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
