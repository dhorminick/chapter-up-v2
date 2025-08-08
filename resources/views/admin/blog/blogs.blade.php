@extends('admin.layout.template')
@section('tital','Blogs')
@section('contant')

<!-- Multilingual -->
<div class="col-4 mt-2 ">
    <x-greetings/>
 </div>
<section id="multilingual-datatable">
    <div class="row">
        <div class="col-12">
            <div>
                <div class="card-header border-bottom">
                    <h4 class="card-title"> Blogs</h4>
 <div class="row">
                    <div class="col-md-6">
                        <a href="{{route('blog.create')}}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus"></i> Add New
                        </a>
                    </div>
            </div>
                <div class="card-datatable">

                    <table id="example" class="dt-multilingual table table-striped table-bordered ">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Category</th>
                                <th>Title</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                            <tbody>
                                @foreach ($Blogs as $user)
                                <tr>
                                    <td>{{$loop->index+1}}</td>
                                    <td>{{$user->cat_name}}</td>
                                    <td>{{$user->title}}</td>
                                    <td style="display: flex">
                                        {{-- <a href="{{route('candidate.show',['adminModel' => $user->id])}}" class="btn btn-primary btn-sm">Show</a> --}}
                                        <a href="{{route('blog.edit', ['Blogs' => $user->id])}}" class="btn btn-primary btn-sm">Edit</a>
                                        {{-- <form id="user-delete-form" method="POST" action="{{ route('meetings.destroy', ['meetingModel' => $user->id]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <a type="submit" class="btn btn-danger btn-sm">Delete</a>
                                        </form> --}}

                                        <form method="post" action="{{route('blog.destroy', ['Blogs'=> $user->id])}}">
                                            @method('delete')
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
<!--/ Multilingual -->


@endsection
