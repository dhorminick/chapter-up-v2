@extends('admin.layout.template')
@section('tital','Add Doctor')
@section('contant')
<div class="container">

    <div class="col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Doctor Form</h4>
                <div class="row">
                    <div class="col-md-6">
                        <a href="{{route('doctor')}}" class="btn btn-sm btn-primary">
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
                <form class="form form-horizontal" method="POST" action="{{route('doctor.store')}}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="name">Doctor Name</label>
                                </div>
                                <div class="col-sm-9">
                                    {{-- <textarea id="title" name="name" class="form-control" required ></textarea> --}}
                                    <input type="text" id="name" class="form-control" name="name"  placeholder="Doctor Name" required  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Group Title</label>
                                </div>
                                <div class="col-sm-9">
                                    <select class="form-select" id="group_id" name="group_id" required>
                                        <option></option>
                                        @foreach ($titles as $title )
                                    <option value="{{$title->id}}">{{$title->title}}</option>
                                    @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="date">Availability Date</label>
                                </div>
                                <div class="col-sm-9">
                                    {{-- <textarea id="title" name="name" class="form-control" required ></textarea> --}}
                                    <input type="date" id="date" class="form-control" name="date" required  placeholder="Date"  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="time">Availability Time</label>
                                </div>
                                <div class="col-sm-9">
                                    {{-- <textarea id="title" name="name" class="form-control" required ></textarea> --}}
                                    <input type="time" id="time" class="form-control" name="time"  placeholder="Time" required  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="day">Availability Day</label>
                                </div>
                                <div class="col-sm-9">
                                    {{-- <textarea id="title" name="name" class="form-control" required ></textarea> --}}
                                    <input type="text" id="day" class="form-control" name="day"  placeholder="Day" required  />
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="photo">Photo</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="file" id="photo" class="form-control" name="photo"  placeholder="" required  />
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

