@extends('client.layouts.master')
@section('title')
    Professional - {{ config('app.name') }}
@endsection

@section('content')
    <section>
        <div class="block double-gap-top double-gap-bottom">
            <div style=" background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), url(img/Online-therapy-2.jpg) no-repeat; background-size: cover"
                 class="parallax scrolly-invisible layer"></div><!-- PARALLAX BACKGROUND IMAGE -->
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="simple-text-block ">
                            <h3>Meet our Mental Wellness Professionals</h3>
                            <span class="text-center font-weight-bold">
                                All of our Mental Wellness Professionals have experience supporting with relationship breakdowns, anxiety, depression, stress management,
                                as well as additional concerns. An evidence-based, skills-focused approach that is personalised is applied. They are independent professionals
                                that partner with Chapterup to assist your healing journey.
                            </span>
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
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="team">
                                        <div class="team-img"><img src="img/suha.jpg" alt=""/></div>
                                        <div class="team-detail">
                                            <h3><a href="#" title="">Suha</a></h3>
                                            <span>Licenced Therapist</span>
                                            <p>Solution focussed Grief Therapy</p>
                                            <p>Ego state therapy & Healing fractured self</p>
                                            <p>EMDR Psychotherapy</p>
                                            <p>CBT Therapy</p>
                                            <a href="{{ url('client') }}" title="" style="font-weight: bold; ">BOOK NOW <i
                                                        class="la la-long-arrow-right"></i></a>
                                        </div>
                                    </div><!-- Team -->
                                </div>
                                <div class="col-lg-4">
                                    <div class="team">
                                        <div class="team-img"><img src="img/titin.jpg" alt=""/></div>
                                        <div class="team-detail">
                                            <h3><a href="#" title="">Titin</a></h3>
                                            <span>Holistic Counsellor & Empowerment coach</span>
                                            <p>Panic healing</p>
                                            <p>Breath therapy</p>
                                            <p>Gesalt therapy</p>
                                            <p>Coach people to unleash full potential</p>
                                            <a href="{{ route('client.register') }}" title="" style="font-weight: bold; ">BOOK NOW <i
                                                        class="la la-long-arrow-right"></i></a>
                                        </div>
                                    </div><!-- Team -->
                                </div>
                                <div class="col-lg-4">
                                    <div class="team">
                                        <div class="team-img"><img src="img/amina.jpg" alt=""/></div>
                                        <div class="team-detail">
                                            <h3><a href="#" title="">Amina</a></h3>
                                            <span>Mental wellness coach</span>
                                            <p>Relationships (social, family, and romantic</p>
                                            <p>Anxiety & Depression</p>
                                            <p>Eating disorders & Body image</p>
                                            <p>Trauma healing</p>
                                            <a href="{{ url('client') }}" title="" style="font-weight: bold; ">BOOK NOW <i
                                                        class="la la-long-arrow-right"></i></a>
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
@endsection
