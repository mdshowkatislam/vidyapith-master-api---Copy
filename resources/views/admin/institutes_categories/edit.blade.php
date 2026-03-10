@extends('layouts.admin')
@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h4 style="float:left">Edit Institute Categories</h4>
            <a style="float:right; font-size:18px;" class="btn btn-outline-info" href="{{route('admin.institutes-categories.index')}}">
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
                <form id="instituteCategoryEditForm">
                    @csrf
                    <div class="mb-3">
                        <label for="title_bn" class="form-label">Title Bn</label>
                        <input name="title_bn" value="{{ @$editData->title_bn }}" type="text" class="form-control" id="title_bn">

                    </div>

                    <div class="mb-3">
                        <label for="title_en" class="form-label">Title En</label>
                        <input name="title_en" value="{{ @$editData->title_en }}" type="text" class="form-control">
                    </div>
                    <div class="mb-3">
                        <div class="form-group">
                            <label for="rec_status">Status</label>
                            <select class="form-control {{ $errors->has('rec_status') ? 'is-invalid' : '' }}"
                                name="rec_status" id="rec_status">

                                <option value="1" {{ @$editData->rec_status == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ @$editData->rec_status == 0 ? 'selected' : '' }}>Inactive</option>

                            </select>
                            @if ($errors->has('rec_status'))
                                <span class="text-danger">{{ $errors->first('rec_status') }}</span>
                            @endif

                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="sort_order" class="form-label">Sort Order</label>
                        <input name="sort_order" required="true" value="{{@$editData->sort_order}}" type="number" class="form-control" id="sort_order">

                    </div>
                    <input id="data-id" type="hidden" value="{{ @$editData->id }}">
                    <button type="submit" class="btn btn-primary mt-2">Update</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>

window.apiUrl = "{{ config('app.master_base_url') }}";
const indexUrl = '{{ route("admin.institutes-categories.index") }}';
$(document).ready(function() {

    $('#instituteCategoryEditForm').submit(function(e) {
        e.preventDefault(); 
        var id = $('#data-id').val();
        var formData = $(this).serialize();
        $.ajax({
            url: apiUrl+'/institutes-categories/' + id,
            type: 'PATCH',
            data: formData,
            success: function(response) {
                console.log(response);
                window.location.href = indexUrl;
            },
            error: function(xhr, status, error) {
                // Handle error response
                console.error(xhr.responseText);
            }
        });
    });



});


</script> 
@endsection