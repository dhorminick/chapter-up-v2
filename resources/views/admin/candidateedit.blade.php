@extends('admin.layout.template')
@section('tital','Edit Doctor')
@section('contant')
<div class="container">
    <div class="col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Psychiatrist Edit Form</h4>
            </div>
            <div class="card-body">
                <form class="form form-horizontal" method="post" action="{{url('admin/doctorupdate')}}/{{$doctor->id}}">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="name">Name</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="name" class="form-control" value="{{ $doctor->name}}" name="name"  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="email">Email</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="email" id="email" class="form-control" value="{{$doctor->email}}" name="email" />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="phone">Phone</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="number" id="phone" class="form-control" value="{{$doctor->phone}}" name="phone" />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="password">Password</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="password" id="password" class="form-control" value="{{$doctor->password}}" name="password"  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="clinic">Clinic Name</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="clinic" class="form-control" value="{{$doctor->clinic}}" name="clinic"  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="address">Address</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="addees" class="form-control" value="{{$doctor->address}}" name="address" />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="expert">Experties</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="expert" class="form-control" value="{{$doctor->expert}}" name="expert" />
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
                            <button type="submit" class="btn btn-primary me-1">Submit</button>
                            <button type="reset" class="btn btn-outline-secondary">Reset</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
