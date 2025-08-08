@extends('admin.layout.template')
@section('tital','Edit Package')
@section('contant')
<div class="container">

    <div class="col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Package Form</h4>
                <div class="row">
                    <div class="col-md-6">
                        <a href="{{route('package')}}" class="btn btn-sm btn-primary">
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
                <form class="form form-horizontal" method="POST" action="{{route('package.update', ['packageModel' => $packageModel->id])}}">
                    @csrf
                    {{ method_field('PUT') }}
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Package Title</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="title"  placeholder="tital" value="{{$packageModel->title}}" required />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="description">Description</label>
                                </div>
                                <div class="col-sm-9">
                                    <textarea id="description" name="description" class="form-control" value="" required >{{$packageModel->description}}</textarea>
                                    {{-- <input type="text" id="description" class="form-control" name="description"  placeholder="" value="{{$packageModel->description}}" required/> --}}
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="price">Price</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="number" id="price" class="form-control" name="price"  placeholder="" value="{{$packageModel->price}}" required />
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
