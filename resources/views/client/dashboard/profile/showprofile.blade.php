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
                <form class="form form-horizontal" method="" action="">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="photo">Profile Photo</label>
                                </div>
                                <div class="col-sm-3">
                                    <img src="{{$adminModels->photo ? $adminModels->photo : asset('photos/Avatar-PNG-Image.png')}}" alt="Profile Photo" style="vertical-align: middle; width: 100px; height: 100px;  border-radius: 0%; border: 1px solid;" class="Profile Photo">
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="username">Name</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="username" class="form-control" name="username" value="{{$adminModels->username}}" placeholder="Name" disabled />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="email">Email</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="email" id="email" class="form-control" name="email" value="{{$adminModels->email}}" placeholder="Email" disabled />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="phone">Phone</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="number" id="mobile" class="form-control" name="mobile" value="{{$adminModels->mobile}}" placeholder="Phone" disabled />
                                </div>
                            </div>
                        </div>
                        {{-- <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="password">Password</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="password" id="password" class="form-control" name="password" value="{{$adminModels->password}}" placeholder="Password" disabled />
                                </div>
                            </div>
                        </div> --}}
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="City">City</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="city" class="form-control" name="city" value="{{$adminModels->city}}" placeholder="City" disabled />
                                </div>
                            </div>
                        </div>
                        {{-- <div class="col-sm-9 offset-sm-3">
                            <div class="mb-1">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheck1" />
                                    <label class="form-check-label" for="customCheck1">Remember me</label>
                                </div>
                            </div>
                        </div> --}}
                        <div class="col-sm-9 offset-sm-3">
                            {{-- <button type="submit" class="btn btn-primary me-1">Edit</button> --}}
                            <a href="{{route('profile.edit', ['adminModel' => $adminModels->id])}}" class="btn btn-primary btn-sm">Edit</a>
                            {{-- <button type="reset" class="btn btn-outline-secondary">Reset</button> --}}
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
