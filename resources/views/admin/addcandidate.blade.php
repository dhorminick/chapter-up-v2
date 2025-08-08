@extends('admin.layout.template')
@section('tital','Show Candidate')
@section('contant')
<div class="container">
    <div class="col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Candidate Form</h4>
                <div class="row">
                    <div class="col-md-6">
                        <a href="{{route('candidate')}}" class="btn btn-sm btn-primary">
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
                                    <label class="col-form-label" for="username">Name</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="username" class="form-control" name="username" value="{{$adminModel->username}}" placeholder="Name" disabled />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="email">Email</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="email" id="email" class="form-control" name="email" value="{{$adminModel->email}}" placeholder="Email" disabled />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="phone">Phone</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="number" id="mobile" class="form-control" name="mobile" value="{{$adminModel->mobile}}" placeholder="Phone" disabled />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="password">Password</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="password" id="password" class="form-control" name="password" value="{{$adminModel->password}}" placeholder="Password" disabled />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="City">City</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="city" class="form-control" name="city" value="{{$adminModel->city}}" placeholder="City" disabled />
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
                        {{-- <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-primary me-1">Submit</button>
                            <button type="reset" class="btn btn-outline-secondary">Reset</button>
                        </div> --}}
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
