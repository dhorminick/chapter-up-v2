@extends('admin.layout.template')
@section('tital','Add Feature')
@section('contant')
<div class="container">

    <div class="col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Feature Form</h4>
                <div class="row">
                    <div class="col-md-6">
                        <a href="{{route('feature')}}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus"></i> Back
                        </a>
                    </div>
            </div>
            </div>
            <div class="col-4 mt-2 ">
                @if(session()->has('message'))
    <div class="alert alert-success">
        {{ session()->get('message') }}
    </div>
@endif
             </div>
            <div class="card-body">
                <form class="form form-horizontal" method="POST" action="{{route('feature.store')}}">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Package Title</label>
                                </div>
                                <div class="col-sm-9">
                                    <select class="form-select" id="package_id" name="package_id">
                                        @foreach ($packages as $package )
                                        <option value="{{$package->id}}">{{$package->title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="feature">Feature</label>
                                </div>
                                <div class="col-sm-9">
                                    <textarea id="feature" name="feature" class="form-control" required ></textarea>
                                    {{-- <input type="text" id="description" class="form-control" name="description"  placeholder=""  required/> --}}
                                </div>

                            </div>
                        </div>
                        <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-primary me-1">Submit</button>
                            <button type="reset" class="btn btn-outline-secondary">Reset</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- <script>
        CKEDITOR.replace( 'description' );
    </script> --}}
@endsection

