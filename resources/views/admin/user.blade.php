@extends('admin.layout.template')
@section('tital','User Data')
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
                    <h4 class="card-title"> Data-Table of Users</h4>
                </div>
                <div class="card-datatable">

                    <table id="example" class="dt-multilingual table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Password</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                            <tbody>
                                @foreach ($users as $user)
                                <tr>
                                    <td>{{$user->name}}</td>
                                    <td>{{$user->email}}</td>
                                    <td>{{$user->password}}</td>
                                    <td>{{$user->phone}}</td>
                                    <td>{{$user->address}}</td>
                                    <td>
                                        <a href="{{url('admin/userdelete')}}/{{$user->id}}" class="btn btn-danger btn-sm">Delete</a>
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
