@extends('client.layouts.master')
@section('title')
    About Us - {{ config('app.name') }}
@endsection
@section('content')
    <section>
        <div class="block double-gap-top double-gap-bottom">
            <div
                style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), url(img/img_0596.jpg) no-repeat center;"
                class="parallax scrolly-invisible layer"></div><!-- PARALLAX BACKGROUND IMAGE -->
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="simple-text-block">
                            <h3>Help you Heal towards your next chapter</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="">
        <div class="block">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="how-works">
                            <div class="how-workimg"><img src="img/Online-1024x683.jpg" alt=""/></div>
                            <div class="how-work-detail">
                                <div class="how-work-box">
                                    <h3>Our Story</h3>
                                    <p>
                                        We are living through unprecedent times where the pandemic has unravelled most
                                        of our lives. From relationships, careers, limited social interactions, tensions
                                        among families in lockdown together and fear of illness are some of the examples
                                        that have led to deterioration of our mental wellbeing.

                                        Our founder suffered the same fate due to the turbulence of the pandemic and
                                        relied on support groups and one on one discussions with wellness coaches to
                                        finally recover.

                                        We are now on a mission to help restore peace and happiness in our members lives
                                        through our group support discussions and through our network of mental wellness
                                        coaches and energy healers.

                                        If you are not feeling your normal self, please don’t suffer in silence. Reach
                                        out for support today. We will be with your through your healing journey.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-5">
        <div class="block gray">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="heading">
                            <h2>Meet some of our Leads</h2>
                        </div><!-- Heading -->
                        <div class="team-sec">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="team">
                                        <div class="team-img"><img src="img/team-1.jpg" alt=""/></div>
                                        <div class="team-detail">
                                            <h3><a href="#" title="">Marie</a></h3>
                                            <p>Is a Mental Wellness Coach that assists you with finding practical
                                                solutions to any difficulties you might be facing</p>
                                            {{--                                            <a href="#" title="">View Resume <i class="la la-long-arrow-right"></i></a>--}}
                                        </div>
                                    </div><!-- Team -->
                                </div>
                                <div class="col-lg-4">
                                    <div class="team">
                                        <div class="team-img"><img src="img/team-2.jpg" alt=""/></div>
                                        <div class="team-detail">
                                            <h3><a href="#" title="">Gave</a></h3>
                                            <p>Has been trained as a Life Coach and brings helps you build life goals
                                                and execute on them</p>
                                            {{--                                            <a href="#" title="">View Resume <i class="la la-long-arrow-right"></i></a>--}}
                                        </div>
                                    </div><!-- Team -->
                                </div>
                                <div class="col-lg-4">
                                    <div class="team">
                                        <div class="team-img"><img src="img/team-5.jpg" alt=""/></div>
                                        <div class="team-detail">
                                            <h3><a href="#" title="">Kendall</a></h3>
                                            <p>Focusses on energy healing practices to bring the trapped negative energy
                                                to the surface and release them</p>
                                            {{--                                            <a href="#" title="">View Resume <i class="la la-long-arrow-right"></i></a>--}}
                                        </div>
                                    </div><!-- Team -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="block double-gap-top double-gap-bottom">
            <div
                style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), url(img/Onlinetherpay.jpg) no-repeat; background-position: center;"
                class="parallax scrolly-invisible layer"></div><!-- PARALLAX BACKGROUND IMAGE -->
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="simple-text-block book_ho">
                            <h3>Join Us as a Lead</h3>
                            <span>We are looking for people that are passionate about Mental Wellbeing and want to help people through their healing journey. Join our mission and let’s find a pathway to help live a healthier and happier life. Contact us today to join the team.</span>
                            <a href="{{ route('client.register') }}" title="" >Book a free Discussion</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
