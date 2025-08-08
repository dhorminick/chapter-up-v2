@extends('admin.layout.template')
@section('tital','Candidate Data')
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
                    <h4 class="card-title"> Data-Table of Candidate</h4>

                <div class="card-datatable">

                    <table id="example" class="dt-multilingual table table-striped table-bordered ">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>User Type</th>
                                <th>Phone</th>
                                <th>City</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                            <tbody>
                                @foreach ($adminModels as $user)
                                <tr>
                                    <td>{{$loop->index+1}}</td>
                                    <td>{{$user->username}}</td>
                                    <td>{{$user->email}}</td>
                                    <td>{{$user->user_type}}</td>
                                    <td>{{$user->mobile}}</td>
                                    <td>{{$user->city}}</td>
                                    <td style="display: flex">
                                        <a href="{{route('candidate.show',['adminModel' => $user->id])}}" class="btn btn-primary btn-sm">Show</a>
                                        {{-- <a href="{{url('admin/doctoredit')}}" class="btn btn-primary btn-sm">Edit</a> --}}
                                        {{-- <form id="user-delete-form" method="POST" action="{{ route('candidate.destroy', ['user' => $user->id]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <a type="submit" class="btn btn-danger btn-sm">Delete</a>
                                        </form> --}}

                                        <form method="post" action="{{route('candidate.destroy',$user->id)}}">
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
