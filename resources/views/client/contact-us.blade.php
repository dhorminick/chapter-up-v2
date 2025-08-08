@extends('client.layouts.master')
@section('title')
    Contact Us - {{ config('app.name') }}
@endsection
@section('content')
    <section>
        <div class="block double-gap-top double-gap-bottom">
            <div style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url(img/healing.jpg) repeat scroll 60%  transparent; background-position: bottom;"
                 class="parallax scrolly-invisible layer "></div><!-- PARALLAX BACKGROUND IMAGE -->
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="form-location-sec px-5">
                            <h3>Contact Us</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="block">
            <div class="container">
                <div class="col">
                    <div class="col-lg-12 column">
                        <div class="job-single-sec text-center">
                            <div class="job-single-head">
                                <div class="extra-login">
                                    <span>  <i class="fa-regular fa-address-card" style="color: #8c52ff; font-size: 24px"></i>  </span>
                                </div>
                            </div><!-- Job Head -->
                            <div class="job-details">
                                <h3 style="font-weight: bold"><span style="color: #8c52ff; font-weight: bold;">Email:</span> hello@chapterup.com</h3>
                                <p style="font-size: 16px; font-weight: bold">
                                    If you or someone you know is in immediate help,<br>
                                    there are several places you can turn to for help.
                                </p>
                                <h6 style="font-weight: bold">USA:</h6>
                                <p style="font-size: 14px;">
                                    National Suicide Prevention Hotline: Call 1-800-273-8255
                                </p>
                                <p style="font-size: 14px;">
                                    Crisis Text Line: Text Home to 741-741
                                </p>
                                <p style="font-size: 14px;">
                                    Emergency – 911
                                </p>
                                <h3 style="font-weight: bold">Australia:</h3>
                                <p style="font-size: 14px;">Lifeline – 13 11 14</p>
                                <p style="font-size: 14px;">Kids Helpline – 1800 55 1800</p>
                                <p style="font-size: 14px;">Emergency – 000</p>
                            </div>
                        </div>
                    </div>
                    {{--                    <div class="col-lg-6 column">--}}
                    {{--                        <div class="contact-textinfo">--}}
                    {{--                            <img src="img/img_f.webp" alt="">--}}
                    {{--                        </div>--}}
                    {{--                    </div>--}}

                </div>
            </div>
        </div>
    </section>

    <section class="overlape">
        <div class="block">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5"></div>
                    <div class="col-lg-4">
                        <div class="cand-details-sec ">
                            <div class="row">
                                <div class="col-lg-12 column ">
                                    <div class="cand-details ">
                                        <div class="companyies-fol-sec">
                                            <h2 class="px-3">Social Networks</h2>
                                            <div class="cmp-follow ">
                                                <div class="row">
                                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12">
                                                        <a href="#" title=""><i class="fa-brands fa-facebook"
                                                                                style="color: #4267B2; font-size: 18px"></i></a>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12">
                                                        <a href="#" title=""><i class="fa-brands fa-instagram"
                                                                                style="color:#833AB4; font-size: 18px"></i></a>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12">
                                                        <a href="#" title=""><i class="fa-brands fa-linkedin"
                                                                                style="color:#0072b1; font-size: 18px"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3"></div>

                </div>
            </div>
        </div>
    </section>

@endsection
