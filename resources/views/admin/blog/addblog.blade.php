@extends('admin.layout.template')
@section('tital','Add Blog')
@section('contant')
<div class="container">

    <div class="col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Blog Form</h4>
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
                <form class="form form-horizontal" method="POST" action="{{route('blog.store')}}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="name">Category</label>
                                </div>
                                <div class="col-sm-9">
                                    <select class="form-select" id="group_id" name="group_id">
                                        <option></option>
                                        @foreach ($titles as $title )
                                    <option value="{{$title->id}}">{{$title->title}}</option>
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
                                    <input type="text" id="name" class="form-control" name="name"  placeholder="Doctor Name"  />  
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
                                    <textarea id="description" name="description" rows="10" cols="94">{{ old('description') }}</textarea>
                                </div>
                            </div>
                        </div>
                        

                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="photo">Image</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="file" id="image" class="form-control" name="photo"  placeholder=""  />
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
    <script>
        CKEDITOR.replace( 'description' );
    </script>
@endsection

