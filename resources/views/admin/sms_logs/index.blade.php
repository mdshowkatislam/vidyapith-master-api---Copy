@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-12">
                <h5>{{ trans('cruds.log.title_singular') }} {{ trans('global.list') }}</h5>
            </div>
            <div class="col-md-12">
                <div class="float-right">
                    <form method="GET" action="{{ route('admin.sms-logs.index') }}">
                        <div class="row align-items-end">
                            <div class="col-md-2">
                                <label for="eiin">EIIN</label>
                                <input type="text" name="eiin" class="form-control" value="{{ request()->eiin }}" placeholder="EIIN">
                            </div>

                            <div class="col-md-2">
                                <label for="eiin">Created By</label>
                                <input type="text" name="created_by" class="form-control" value="{{ request()->created_by }}" placeholder="Created By">
                            </div>

                            <div class="col-md-2">
                                <label for="mobile">Mobile</label>
                                <input type="text" name="mobile" class="form-control" value="{{ request()->mobile }}" placeholder="Mobile">
                            </div>

                            <div class="col-md-2">
                                <label for="status">Status</label>
                                <select name="status" class="form-control">
                                    <option value="">-- All --</option>
                                    <option value="success" {{ request()->status == 'success' ? 'selected' : '' }}>Success</option>
                                    <option value="failed" {{ request()->status == 'failed' ? 'selected' : '' }}>Failed</option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="from_date">From Date</label>
                                <input type="date" name="from_date" class="form-control" value="{{ request()->from_date }}">
                            </div>

                            <div class="col-md-2">
                                <label for="to_date">To Date</label>
                                <input type="date" name="to_date" class="form-control" value="{{ request()->to_date }}">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-10 text-end">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
                                <a href="{{ route('admin.sms-logs.index') }}" class="btn btn-secondary"><i class="fas fa-sync-alt"></i> Reset</a>
                                <a href="{{ route('admin.sms-logs.export', request()->all()) }}" class="btn btn-success">
                                    <i class="fas fa-file-excel"></i> Export Excel
                                </a>
                                <a href="{{ route('admin.sms-logs.pdf', request()->all()) }}" class="btn btn-danger">
                                    <i class="fas fa-file-pdf"></i> Export PDF
                                </a>
                            </div>
                            <div class="col-md-2"> Total : {{ $logs->total() }}</div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>
                            Sl.
                        </th>
                        <th>
                            Eiin
                        </th>
                        <th>
                            Mobile
                        </th>
                        <th>
                            Text
                        </th>
                        <th>
                            Status
                        </th>
                        <th>
                            Date
                        </th>
                        <th>
                            Create By
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $key => $log)
                        <tr data-entry-id="{{ $log->id }}">
                            <td>
                                {{ ($logs->currentPage() - 1) * $logs->perPage() + $key + 1 }}
                            </td>
                            <td>
                                {{ $log->eiin ?? '' }}
                            </td>
                            <td>
                                {{ $log->mobile ?? '' }}
                            </td>
                            <td>
                                {{ $log->sms_content ?? '' }}
                            </td>
                            <td>
                                {{ $log->status ?? '' }}
                            </td>
                            <td>
                                {{ $log->date_time ?? '' }}
                            </td>
                            <td>
                                {{ $log->createBy->name ?? '' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>
            <div class="np-pagination-section d-flex justify-content-end align-items-center">
                <div class="np-select-page-number d-flex align-items-center">
                    {{ $logs->appends(['search' => @$search])->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>



@endsection
@section('scripts')
@parent
<script>
    $(function () {
  let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
  
  $.extend(true, $.fn.dataTable.defaults, {
    orderCellsTop: true,
    order: [[ 1, 'desc' ]],
    pageLength: 100,
  });
  let table = $('.datatable-Log:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection