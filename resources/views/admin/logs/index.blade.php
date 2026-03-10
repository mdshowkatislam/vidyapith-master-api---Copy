@extends('layouts.admin')
@section('content')
@can('log_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.logs.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.log.title_singular') }}
            </a>
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-8">
                {{ trans('cruds.log.title_singular') }} {{ trans('global.list') }}
            </div>
            <div class="col-md-3">
                <div class="float-right">
                    <form class="form-inline" method="get" action="{{ route("admin.logs.index") }}" enctype="multipart/form-data">
                        <div class="input-group">
                            <div class="form-outline">
                                <input type="search"  class="form-control" name="search" value="{{@$search}}" class="form-control" placeholder="Search..." />
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-1">
                Total : {{ $logs->total() }}
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>
                            {{ trans('cruds.log.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.log.fields.method') }}
                        </th>
                        <th>
                            {{ trans('cruds.log.fields.remote_address') }}
                        </th>
                        <th>
                            {{ trans('cruds.log.fields.url') }}
                        </th>
                        <th>
                            {{ trans('cruds.log.fields.headers') }}
                        </th>
                        <th>
                            {{ trans('cruds.log.fields.body') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $key => $log)
                        <tr data-entry-id="{{ $log->id }}">
                            <td>
                                {{ $log->id ?? '' }}
                            </td>
                            <td>
                                {{ $log->method ?? '' }}
                            </td>
                            <td>
                                {{ $log->remote_address ?? '' }}
                            </td>
                            <td>
                                {{ $log->url ?? '' }}
                            </td>
                            <td>
                                {{ $log->headers ?? '' }}
                            </td>
                            <td>
                                {{ $log->body ?? '' }}
                            </td>
                            <td>
                                @can('log_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.logs.show', $log->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan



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