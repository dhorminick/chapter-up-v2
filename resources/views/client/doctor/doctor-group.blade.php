@extends('client.layouts.master')
@section('title')
Registration - {{ config('app.name') }}
@endsection
@section('content')

<section>
    <div class="block no-padding  gray">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="inner2">
                        <div class="inner-title2">
                            <!-- <h3>Select A Group</h3> -->
                        </div>
                        <div class="page-breacrumbs">
                            <ul class="breadcrumbs">
                                <li><a href="{{ route('index.home') }}" title="">Home</a></li>
                                <li><a href="{{ route('doctor.register') }}" title="">Register As A Professional</a></li>

                            </ul>
                        </div>
                    </div>

                </div>
                @error('email')
                <div class="alert alert-success col-12" role="alert">
                    {{ $message }}
                </div>
                @enderror
                @if(isset($cpwd))
                <div class="alert alert-danger col-12" role="alert">
                    {{ $cpwd }}
                </div>
                @endif
                @if(isset($success))
                <div class="alert alert-danger col-12" role="alert">
                    {{ $success }}
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
<!-- Group Cards -->
<section>
    <div class="block gray">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 mt-5">
                    <div class="heading">
                        <h2>Join a Group</h2>
                        <span>________</span>
                    </div>
                    <!-- Heading -->
                    <div class="blog-sec">
                        <div class="row">
                            @foreach ($groups as $group )
                            <div class="col-lg-3">
                                <div class="my-blog">
                                    <div class="blog-thumb">
                                        <a href="#" title=""><img src='{{ $group->photo }}' alt="photo" /></a>
                                    </div>
                                    <div class="blog-details text-justify px-3">
                                        <h3><a href="#" title="">{{$group->title}}</a></h3>
                                        <p>{{$group->description}}</p>
                                        <a href="{{ url('doctor-availability/'.$group->id) }}" id="redirect" data-id="{{$group->id}}" title="" style="font-weight: bold; color: #8c52ff">JOIN<i class="la la-long-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Group Cards -->
<script>
    function checkDigit(event) {
        var code = (event.which) ? event.which : event.keyCode;

        if ((code < 48 || code > 57) && (code > 31)) {
            return false;
        }

        return true;
    }

    function checkString(event) {
        var code = (event.which) ? event.which : event.keyCode;

        if ((code < 48 || code > 57) && (code > 31)) {
            return true;
        }

        return false;
    }
</script>

@endsection
@section('scripts')
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $("#redirect").click(function(e) {
        e.preventDefault();
       var id = $(this).data('id');
        $.ajax({
            type: "POST",
            url: "{{ route('doctor.groups.store') }}",
            data: {
                id: id
            },
            success: function(data) {
                window.location.href = "{{ url('doctor-availability/'.session()->get('d_cat'))}}";
            }
        });
    });
</script>
@endsection