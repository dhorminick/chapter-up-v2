@extends('client.layouts.master')
@section('title')
    Professional - {{ config('app.name') }}
@endsection

@section('content')
    <section>
        <div class="block double-gap-top double-gap-bottom">
            <div style=" background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), url(img/Online-therapy-2.jpg) no-repeat; background-size: cover"
                 class="parallax scrolly-invisible layer"></div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="simple-text-block ">
                            <h3>We have the right Mental wellbeing Professionals for you</h3>
                            {{-- <span class="text-center font-weight-bold">

                            </span> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="block gray">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="heading">
                            <h2>Meet some of our Professionals</h2>
                        </div><!-- Heading -->
                        <div class="team-sec">
                            <div class="row ">
                            


                                @foreach ($doctors as $doctor)
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <div class="team">
                                        <div class="team-img"><img src="{{$doctor->photo}}" alt="photo"/></div>
                                        <div class="team-detail">
                                            <h2>{{$doctor->title}}</h2>
                                            <span>{{$doctor->time}} US EST {{$doctor->day}}</span>
                                            <h4> Facilated By - {{$doctor->name}}</h4>
                                            <a href="{{ url('payment/'.$doctor->id) }}" title="" style="font-weight: bold; color: #8c52ff">BOOK NOW <i
                                                        class="la la-long-arrow-right"></i></a>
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
@endsection
