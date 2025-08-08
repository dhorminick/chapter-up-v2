@extends('admin.layout.template')
@section('tital','Edit Group')
@section('contant')
<div class="container">

    <div class="col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Group Form</h4>
                <div class="row">
                    <div class="col-md-6">
                        <a href="{{route('allgroup')}}" class="btn btn-sm btn-primary">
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
                <form class="form form-horizontal" method="POST" action="{{route('allgroup.update', ['groupModel' => $groupModel->id])}}" enctype="multipart/form-data">
                    @csrf
                    {{ method_field('PUT') }}
                    {{-- <input type="hidden" name="_method" value="PUT"> --}}
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Group Title</label>
                                </div>
                                <div class="col-sm-9">
                                    <textarea id="title" name="title" class="form-control" value =""  required >{{$groupModel->title}}</textarea>
                                    {{-- <input type="text" id="title" class="form-control" name="title"  placeholder="tital"  /> --}}
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="description">Description</label>
                                </div>
                                <div class="col-sm-9">
                                    <textarea id="description" name="description" class="form-control" value ="" required >{{$groupModel->description}}</textarea>
                                    {{-- <input type="text" id="description" class="form-control" name="description"  placeholder=""  required/> --}}
                                </div>

                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="photo">Photo</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="hidden" id="photohidden" name="photohidden" required value="{{$groupModel->photo}}">
                                    <input type="file" id="photo" class="form-control" name="photo" required value ="{{$groupModel->photo}}" placeholder=""  />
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

