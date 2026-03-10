@extends('layouts.app')
    
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Loading') }}</div>
  
                <div class="card-body">
                <form action="{{ $redirect_uri }}" method="get" id="redirect_uri">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                </form>

                <script>
                    document.getElementById("redirect_uri").submit();
                </script>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection