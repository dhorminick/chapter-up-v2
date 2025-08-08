@extends('client.layouts.master')
@section('title')
    FAQs - {{ config('app.name') }}
@endsection
@section('content')

    <section>
        <div class="block no-padding  gray">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="inner2">
                            <div class="inner-title2">
                                <h3>Queries</h3>
                            </div>
                            <div class="page-breacrumbs">
                                <ul class="breadcrumbs">
                                    <li><a href="{{ route('index.home') }}" title="">Home</a></li>
                                    <li><a href="{{ route('index.faq') }}" title="">FAQs</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="block ">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="faqs">
                            <div class="faq-box">
                                <h2>What type of help can I get in the peer support groups? <i class="la la-minus"></i>
                                </h2>
                                <div class="contentbox">
                                    <p>
                                        ChapterUp runs weekly online zoom peer support discussions with people just like
                                        you with mental health lived experiences. There are generally 6 members in each
                                        group that offers a supportive, open and honest space for mental health
                                        discussions. You can learn practical tips and coping mechanisms through your
                                        peers. </p>
                                </div>
                            </div>
                            <div class="faq-box">
                                <h2>How do I find a peer support groups and is there a commitment? <i
                                            class="la la-minus"></i></h2>
                                <div class="contentbox">
                                    <p>
                                        Once you sign up, we’ll recommend groups that might be a match for you based on
                                        our conversation with you. Ideally a 3 month commitment would work best to see
                                        benefits and we would encourage a minimum 1 month commitment.
                                    </p>
                                </div>
                            </div>
                            <div class="faq-box">
                                <h2>Does ChapterUp offer one-on-one services? <i class="la la-minus"></i></h2>
                                <div class="contentbox">
                                    <p>
                                        Yes, we can connect you with one of our mental wellness coaches for one on one
                                        session where they will set the price. Our members have had amazing sessions to
                                        date based on feedback. </p>
                                </div>
                            </div>
                            <div class="faq-box">
                                <h2>How much does it cost to join and is there a free trial? <i class="la la-minus"></i>
                                </h2>
                                <div class="contentbox">
                                    <p>
                                        First 15 minute video call to get to know is free aswell as the first group
                                        session. We would appreciate a payment of $10 a month to be a member of this
                                        amazing community we are building. </p>
                                </div>
                            </div>
                            <div class="faq-box">
                                <h2>Is there an age requirement to join or sign up? <i class="la la-minus"></i></h2>
                                <div class="contentbox">
                                    <p>
                                        Individuals must be 18 years of age or older to register for a member account.
                                    </p>
                                </div>
                            </div>
                            <div class="faq-box">
                                <h2>Can facilitate a discussion a peer group leader? <i class="la la-minus"></i></h2>
                                <div class="contentbox">
                                    <p>
                                        Yes, if you are someone who has lived experience and come from a
                                        training/leadership background, then we would love to speak to you about leading
                                        our support groups. </p>
                                </div>
                            </div>
                            <div class="faq-box">
                                <h2>Can I invite friends or family to join my peer group? <i class="la la-minus"></i>
                                </h2>
                                <div class="contentbox">
                                    <p>
                                        Yes, if you think they can benefit from our mental wellbeing discussions. We
                                        will start with a 15 minute discussion to understand their needs before
                                        assigning them into a support group. </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
