@extends('layouts.admin')
@section('content')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.landing-page-slider.create') }}">
                Add Landing Page Slider
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-header">Landing Page Slider List</div>

        <div class="card-body">
            <div class="table-responsive">
                <table class=" table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Sort Order</th>
                            <th>Action</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sliderData as $key => $data)
                            <tr data-slider-id="{{ $data->id }}">
                                <td>
                                    {{ $data->title ?? '' }}
                                </td>
                                <td>
                                    {{ $data->description ?? '' }}
                                </td>
                                <td>
                                    {!! $data->rec_status == 1 ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inctive</span>' !!}
                                </td>
                                <td>
                                    {{ $data->sort_order ?? '' }}
                                </td>
                                <td>
                                    <a class="btn btn-xs btn-info"
                                        href="{{ route('admin.landing-page-slider.edit', $data->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                    <form action="{{ route('admin.landing-page-slider.destroy', $data->id) }}"
                                        method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');"
                                        style="display: inline-block;">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <input type="submit" class="btn btn-xs btn-danger"
                                            value="{{ trans('global.delete') }}">
                                    </form>
                                </td>


                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    @parent
@endsection
