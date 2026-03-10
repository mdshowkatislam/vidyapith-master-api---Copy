@extends('layouts.admin')
@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h4 style="float:left">Edit landing page slider</h4>
            <a style="float:right; font-size:18px;" class="btn btn-outline-info" href="{{route('admin.landing-page-slider.index')}}">
                Go to list
            </a>
        </div>

        <div class="card-body">
            @if (session()->has('message'))
                <p class="alert alert-info">
                    {{ session()->get('message') }}
                </p>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

        </div>

        <div style="width: 80%; margin:0 auto;" class="card card-primary">

            <div class="card-body">
                <form action="{{ route('admin.landing-page-slider.update',$landingPageSlider->id) }}" method="POST">
                    @method('PUT')
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input name="title" value="{{ @$landingPageSlider->title }}" type="text" class="form-control" id="title">

                    </div>

                    <div class="mb-3">
                        <label for="url" class="form-label">URL</label>
                        <input name="url" value="{{ @$landingPageSlider->url }}" type="text" class="form-control">
                    </div>
                    <div class="mb-3">
                        <div class="form-group">
                            <label class="required" for="rec_status">Status</label>
                            <select class="form-control {{ $errors->has('rec_status') ? 'is-invalid' : '' }}"
                                name="rec_status" id="rec_status">

                                <option value="1" {{ @$landingPageSlider->rec_status == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ @$landingPageSlider->rec_status == 0 ? 'selected' : '' }}>Inactive</option>

                            </select>
                            @if ($errors->has('rec_status'))
                                <span class="text-danger">{{ $errors->first('rec_status') }}</span>
                            @endif

                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="sort_order" class="form-label">Sort Order</label>
                        <input name="sort_order" required="true" value="{{@$landingPageSlider->sort_order}}" type="number" class="form-control" id="sort_order">

                    </div>

                    <div class="form-floating">
                        <label for="floatingTextarea">{{ trans('global.description') }}</label>
                        <textarea class="form-control" name="description" id="floatingTextarea" required>{{@$landingPageSlider->description}}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary mt-2">Save</button>
                </form>
            </div>
        </div>
    </div>
@endsection
