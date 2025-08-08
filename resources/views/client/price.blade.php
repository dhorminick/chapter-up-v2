@extends('client.layouts.master')
@section('title')
    Price - {{ config('app.name') }}
@endsection

@section('content')
    <section>
        <div class="block double-gap-top double-gap-bottom">
            <div data-velocity="-.1"
                 style="background: url(assets/images/resource/bg3.jpg) repeat scroll 50% 422.28px transparent;"
                 class="parallax scrolly-invisible layer blackish"></div><!-- PARALLAX BACKGROUND IMAGE -->
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="form-location-sec">
                            <h3><strong>Price</strong></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="block">
            <div class="container">
                <div class="row">
                <div class="col-lg-12">
                            <div class="plans" style="margin-top: 5px">
                                <div class="row justify-content-center">
                                    @foreach ($packages as $package)
                                    <div class="col-md-4">
                                        <div class="pricetable mt-2 tab-price">
                                            <div class="tab_pro mt-3 text-center mx-auto mx-2 text-wrap ">
                                                <h2>{{$package->title}}</h2>
                                            </div>
                                            <div class="tab_price mt-3 text-center">
                                                <h2>${{$package->price}}/month</h2>
                                                <span>{{$package->description}}</span>
                                                <h4>First meeting free</h4>
                                            </div>

                                            <!-- Price Table -->

                                            <ul class="list-unstyled ml-4 pr-4 pl-2 tab_price_list text-left">
                                                @foreach ($features as $feature)
                                                <li><p><i class="fa-regular fa-circle-check" style="color:#57b35b;"></i>
                                                    {{$feature->feature}}</p></li>
                                                @endforeach
                                                {{-- <li><p><i class="fa-regular fa-circle-check" style="color:#57b35b;"></i>
                                                        Sessions Led by a Mental Wellbeing Professional</p></li>
                                                <li><p><i class="fa-regular fa-circle-check" style="color:#57b35b;"></i>
                                                        Matched With the Best Group for You</p></li>
                                                <li><p><i class="fa-regular fa-circle-check" style="color:#57b35b;"></i>
                                                        Stay Connected Between Sessions Through Exercises, Chat Groups,
                                                        Content</p></li> --}}
                                            </ul>
                                            <div class="tab-btn text-center mx-auto mx-2 text-wrap">
                                                {{-- <a href="{{ url('plan/'.$package->price) }}"> --}}
                                                    <a href="{{ url('plan/'.$package->id) }}">
                                                    Start
                                                    your free trial</a></div>
                                            <p class="text-center mt-2 tab_p">“You can cancel anytime. Your credit card
                                                won’t be charged until after the first session.”</p>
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
