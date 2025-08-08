@extends('client.dashboard.template')
@section('tital','Show Profile')
@section('contant')
<div class="container">
    <div class="col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Profile</h4>
                <div class="row">
                    <div class="col-md-6">
                        <a href="{{url('client')}}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus"></i> Back
                        </a>
                    </div>
            </div>
            </div>
            <div class="card-body">
                @if (count($errors))
      @foreach ($errors->all() as $error)
        <p class="alert alert-danger">{{$error}}</p>
      @endforeach
     @endif
     @if (session()->has('message'))
       <p class="alert alert-danger">{{ session()->get('message') }}</p>
    @endif
                <form class="form form-horizontal" method="POST" action="{{route('updatepassword', ['admin' => $admin->id])}}" enctype="multipart/form-data">
                    @csrf
                    {{ method_field('PUT') }}
                    <div class="row">

                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="password">Password</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="password" id="password" class="form-control" name="oldpassword" value="" placeholder="Old Password" required />
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="password">New Password</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="password" id="newpassword" class="form-control" name="newpassword" value="" placeholder="New Password"  required/>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="password">Confirm Password</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="password" id="password_confirmation" class="form-control" name="password_confirmation" value="" placeholder="New Password" required  />
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-primary me-1">Update</button>
                            {{-- <a href="{{route('profile.edit', ['adminModels' => $adminModels->id])}}" class="btn btn-primary btn-sm">Edit</a> --}}
                            {{-- <button type="reset" class="btn btn-outline-secondary">Reset</button> --}}
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
