@extends('admin.layout.template')
@section('tital','Group Members Data')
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
                    <h4 class="card-title"> Data-Table of Group Members</h4>
                </div>

            <div class="card-body">
                <form class="form form-horizontal" method="POST" action="{{route('members.store')}}">
                    @csrf
                    <div class="row">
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

                        {{-- <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-primary me-1">Submit</button>
                            <button type="reset" class="btn btn-outline-secondary">Reset</button>
                        </div>
                    </div>
                </form> --}}
                        <div class="card-datatable">

                            <table id="example" class="dt-multilingual table table-striped table-bordered ">
                                <thead>
                                    <tr>
                                        <th>Select</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>User Type</th>
                                        <th>Phone</th>
                                        <th>City</th>
                                    </tr>
                                </thead>
                                    <tbody>
                                        @foreach ($users as $user)
                                        <tr>
                                            <td>
                                                <label class="container">
                                                    <input type="checkbox" name="users_id[]" value="{{$user->id}}">
                                                    <span class="checkmark"></span>
                                                  </label>
                                            </td>
                                            <td>{{$user->username}}</td>
                                            <td>{{$user->email}}</td>
                                            <td>{{$user->user_type}}</td>
                                            <td>{{$user->mobile}}</td>
                                            <td>{{$user->city}}</td>

                                        </tr>
                                        @endforeach
                                    </tbody>
                            </table>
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
    </div>
</section>
<!--/ Multilingual -->


@endsection
