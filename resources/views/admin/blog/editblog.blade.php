@extends('admin.layout.template')
@section('tital','Edit Blog')
@section('contant')
<div class="container">

    <div class="col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Blog Form</h4>
                <div class="row">
                    <div class="col-md-6">
                        <a href="{{route('blogs')}}" class="btn btn-sm btn-primary">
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
                <form class="form form-horizontal" method="POST" action="{{route('blog.update', ['Blogs' => $Blogs->id])}}" enctype="multipart/form-data">
                    @csrf
                    {{ method_field('PUT') }}
                     <input type="hidden" name="_method" value="PUT">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="name">Category</label>
                                </div>
                                <div class="col-sm-9">
                                    <select class="form-select" id="group_id" name="group_id">
                                        <option ></option>
                                        @foreach ($titles as $title )
                                    <option value="{{$title->id}}" @if($title->id==$Blogs->cate_id) selected @endif>{{$title->title}}</option>
                                    @endforeach
                                    </select>
                                    {{-- <textarea id="title" name="name" class="form-control" required ></textarea> --}}
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Title</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="name" class="form-control" name="name" value="{{$Blogs->title}}" placeholder="Title"  /> 
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="date">Description</label>
                                </div>
                                <div class="col-sm-9">
                                    {{-- <textarea id="title" name="name" class="form-control" required ></textarea> --}}
                                    <textarea id="description" name="description" rows="10" cols="92">{!! $Blogs->description !!}</textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="photo">Photo</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="hidden" id="photohidden" name="photohidden" value="{{$Blogs->image}}">
                                    <input type="file" id="image" class="form-control" name="photo"   placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            @if($Blogs->image)
                            <img src="{{$Blogs->image}}" width="200px" height="200px" alt="Italian Trulli">
                            @endif
                        </div>
                        <div class="col-12">
                           <br />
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
@section('scripts')
 
@endsection

