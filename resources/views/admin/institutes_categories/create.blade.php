@extends('layouts.admin')
@section('content')
    <div class="card card-primary">
        <div class="card-header">
            Create Institute Category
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
                <form id="instituteCategoryForm">
                    @csrf
                    <div class="mb-3">
                        <label for="title_bn" class="form-label">Title BN</label>
                        <input name="title_bn" value="{{ old('title_bn') }}" type="text" class="form-control" id="title_bn">

                    </div>

                    <div class="mb-3">
                        <label for="title_en" class="form-label required">Title EN</label>
                        <input name="title_en" value="{{ old('title_en') }}" type="text" class="form-control" id="title_en">

                    </div>

                    <div class="mb-3">
                        <div class="form-group">
                            <label class="required" for="rec_status">Status</label>
                            <select class="form-control {{ $errors->has('rec_status') ? 'is-invalid' : '' }}"
                                name="rec_status" id="rec_status">
                                <option value="1" selected>Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            @if ($errors->has('rec_status'))
                                <span class="text-danger">{{ $errors->first('rec_status') }}</span>
                            @endif

                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="sort_order" class="form-label">Sort Order</label>
                        <input name="sort_order" required="true" type="number" class="form-control" id="sort_order">

                    </div>

                    <button type="submit" class="btn btn-primary mt-2">Save</button>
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

    $('#instituteCategoryForm').submit(function(e) {
        e.preventDefault(); 
        
        var formData = $(this).serialize();
        //formData += '&_token={{ csrf_token() }}';
        $.ajax({
            url: apiUrl+'/institutes-categories', 
            type: 'POST',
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
