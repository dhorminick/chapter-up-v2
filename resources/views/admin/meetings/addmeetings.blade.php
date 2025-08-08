@extends('admin.layout.template')
@section('tital','Show Meetings')
@section('contant')
<div class="container">

    <div class="col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Meetings Form</h4>
                <div class="row">
                    <div class="col-md-6">
                        <a href="{{route('meetings')}}" class="btn btn-sm btn-primary">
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
                <form class="form form-horizontal" method="POST" action="{{route('meetings.store')}}">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Meeting Title</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="title"  placeholder="Title" required />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="group_id">Group Title</label>
                                </div>
                                <div class="col-sm-9">
                                    <select class="form-select" id="group_id" name="group_id">
                                        <option></option>
                                        @foreach ($groups as $tital )
                                    <option value="{{$tital->id}}">{{$tital->title}}</option>
                                    @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="date">Date</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="date" id="date" class="form-control" name="date"  placeholder=""  required/>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="time">Time</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="time" id="time" class="form-control" name="time"  placeholder="" required />
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-9 offset-sm-3">
                            <div class="mb-1">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active"  />
                                    <label class="form-check-label" for="is_active">Is Active</label>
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

@endsection
