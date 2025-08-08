@extends('admin.layout.template')
@section('tital','Feature Data')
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
                    <h4 class="card-title"> Data-Table of Features</h4>
 <div class="row">
                    <div class="col-md-6">
                        <a href="{{route('feature.create')}}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus"></i> Add New
                        </a>
                    </div>
            </div>
                <div class="card-datatable">

                    <table id="example" class="dt-multilingual table table-striped table-bordered ">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Package</th>
                                <th>Feature</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                            <tbody>
                                @foreach ($featureModels as $user)
                                <tr>
                                    <td>{{$loop->index+1}}</td>
                                    <td>{{$user->packagename?->title}}</td>
                                    <td>{!!$user->feature!!}</td>
                                    <td style="display: flex">
                                        {{-- <a href="{{route('candidate.show',['adminModel' => $user->id])}}" class="btn btn-primary btn-sm">Show</a> --}}
                                        {{-- <a href="{{route('package.edit', ['packageModel' => $user->id])}}" class="btn btn-primary btn-sm">Edit</a> --}}

                                        <form method="post" action="{{route('feature.destroy', ['featureModel'=> $user->id])}}">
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
