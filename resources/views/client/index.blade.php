@extends('client.layouts.master')
@section('title')
    Home - {{ config('app.name') }}
@endsection

@section('content')

    <section>
        <div class="block no-padding">
            <div class="container fluid">
{{--                <div class="main-featured-sec">--}}
                <div class="new-slide-3">
                        <div class="job-search-sec justify-content-around">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                      <div class="job-search">
                                         <h3 class="text-left">Emotional Support During Life Challenges</h3>
                                        <span class="text-left">“We Put groups of people going through similar life challenges to help each other heal and stay accountable on the road to recovery”</span>
                                        <div class="col-lg-12 float-left">
                                            <form>
                                                <div class="row">
                                                    <div class="col-lg-6 col-md-5 col-sm-12 col-xs-12">
                                                        <div class="job-field ">
                                                            <input type="text" placeholder="Your Email here "/>
                                                            <i class="la la-keyboard-o"></i>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-md-5 col-sm-12 col-xs-12">
                                                        <div class="job-field text-center py-3"
                                                             style="background: #8c52ff; border-radius: 10px; cursor: pointer;">
                                                            <a href="{{ route('client.register') }}" title=""
                                                               class="rounded" style="color: #ffffff;">Join the wait
                                                                list</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                            <div class="job-field text-center p-3"
                                                 style="background: #8c52ff; border-radius: 38px; cursor: pointer;">
                                                <a href="{{ route('client.register') }}" title=""
                                                   style="color: #ffffff">Join
                                                    a Support Group</a>
                                            </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                    <div class="mx-3">
                                        <div class="job-search">
                                            <iframe width="560" height="315"
                                                    src="https://www.youtube-nocookie.com/embed/uzSoHuVkHSk"
                                                    title="YouTube video player"
                                                    frameborder="0"
                                                    allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen>
                                            </iframe>
                                            <span class="text-justify">” I had major life changes that impacted my mental wellbeing. I was struggling to cope and needed the emotional support ChapterUp provided to get me through and plan my future. “</span>
                                            <span class="text-left">“Dani, Divorce Support group”</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
                </div>

{{--            </div>--}}
        </div>
    </section>

    <section>
        <div class="block">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 mt-5">
                        <div class="heading">
                            <h2>A team to help you Heal</h2>
                        </div><!-- Heading -->
                        <div class="how-to-sec style2 no-lines">
                            <div class="how-to">
                                <span class="how-icon" style="background: #8c52ff"><i class="la la-user"
                                                                                      style="color: #ffffff"></i></span>
                                <h3>Built through Lived Experience and backed by Medical Journals</h3>
                                <p>
                                    Created by founders with lived experiences to get you through life challenges like
                                    separation, divorce, toxic relationships, and grief. Backed by medical journals that
                                    promote Group Support. </p>
                            </div>
                            <div class="how-to">
                                <span class="how-icon" style="background: #8c52ff"><i class="la la-file-archive-o"
                                                                                      style="color: #ffffff"></i></span>
                                <h3>Matched for Safety and Support</h3>
                                <p>Matched with people going through similar life challenges. A safe and supportive
                                    online space to receive emotional support, learn coping skills, and heal. </p>
                            </div>
                            <div class="how-to">
                                <span class="how-icon" style="background: #8c52ff"><i class="la la-list"
                                                                                      style="color: #ffffff"></i></span>
                                <h3>Professionally Led</h3>
                                <p>Feel comfortable with your first session before any obligation to join. Membership
                                    starts at $89 per month which is significantly cheaper than a therapy session.
                                </p>
                            </div>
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
                    <div class="col-lg-12 mt-5">
                        <div class="heading">
                            <h2>Join a Group</h2>
                            <span>________</span>
                        </div><!-- Heading -->
                        <div class="blog-sec">
                            <div class="row">
                                @foreach ($groups as $group )
                                    <div class="col-lg-3">
                                        <div class="my-blog">
                                            <div class="blog-thumb">
                                                <a href="#" title=""><img src='{{ $group->photo }}' alt="photo"/></a>
                                            </div>
                                            <div class="blog-details text-justify px-3">
                                                <h3><a href="#" title="">{{$group->title}}</a></h3>
                                                <p>{{$group->description}}</p>
                                                <a href="{{ route('client.register') }}" title=""
                                                   style="font-weight: bold; color: #8c52ff">JOIN<i
                                                        class="la la-long-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                {{-- <div class="col-lg-4">
                                    <div class="my-blog">
                                        <div class="blog-thumb">
                                            <a href="#" title=""><img src="img/toxic.jpg" alt=""/></a>
                                        </div>
                                        <div class="blog-details text-justify px-3">
                                            <h3><a href="#" title="">Narcissistic Relationships</a></h3>
                                            <p>Some days can be mentally exhausting and challenging. Speaking up can
                                                help shape your journey together. Learn tools to build resilience and
                                                look forward to better days ahead. </p>
                                            <a href="#" title="" style="font-weight: bold; color: #8c52ff">JOIN<i
                                                        class="la la-long-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="my-blog">
                                        <div class="blog-thumb">
                                            <a href="#" title="" style="font-weight: bold; color: #8c52ff"><img
                                                        src="img/team-chapter.jpg" alt=""/></a>
                                        </div>
                                        <div class="blog-details text-justify px-3 ">
                                            <h3><a href="#" title="">Grief</a></h3>
                                            <p>Grief is a complicated emotion, it’s the body’s natural response to
                                                trauma and loss. A support group can help with the overwhelming array of
                                                emotions you might be feeling. Please know you’re not alone. </p>
                                            <a href="#" title="" style="font-weight: bold; color: #8c52ff">JOIN<i
                                                        class="la la-long-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div> --}}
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
                style=" background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), url(img/Online-therapy-2.jpg) no-repeat; background-size: cover"
                class="parallax scrolly-invisible layer"></div><!-- PARALLAX BACKGROUND IMAGE -->
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="simple-text-block ">
                            <h3>How it works?</h3>
                            <span class="text-center px-5 font-weight-bold">
                                Signup and answer some questions for us to understand your needs
                                We will match you with the right group that will help your healing journey
                                Attend weekly online video discussions, do self-growth exercises and join our chat group
                            </span>
                            {{--                            <div class="">--}}
                            {{--                                <ul class="list-unstyled text-center offset-3 nav_work">--}}
                            {{--                                    <li><i class="fa-solid fa-check mt-4"></i>    We schedule a 15-minute discussion to understand your needs</li>--}}
                            {{--                                    <li><i class="fa-solid fa-check"></i>    Confirm which group you will be part of (up to 6-8 people) and attend the first discussion</li>--}}
                            {{--                                    <li><i class="fa-solid fa-check"></i>    Confirm if you should consider one on one sessions with a mental wellness coach </li>--}}
                            {{--                                    <li><i class="fa-solid fa-check"></i>    Build a custom plan and join our community</li>--}}
                            {{--                                </ul>--}}
                            {{--                            </div>--}}

                            <a href="#" title="" style="background: #8c52ff; border: none; border-radius: 30px;"
                               onmouseover="this.style.color='#ffffff'">Tell us how yor're felling</a>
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
                    <div class="col-lg-12 column mt-5">
                        <div class="heading">
                            <h2>Helping you find a path that works</h2>
                        </div><!-- Heading -->
                        <div id="toggle-widget" class="experties">
                            <h2>How does Chapter Up work?</h2>
                            <div class="content">
                                <p>
                                    We schedule a 15-minute discussion to understand your needs
                                </p>
                            </div>
                            <h2>How do I meet with my doctor?</h2>
                            <div class="content">
                                <p>
                                    Confirm which group you will be part of (up to 6-8 people) and attend the first
                                    discussion
                                </p>
                            </div>
                            <h2>Do you accept insurance?</h2>
                            <div class="content">
                                <p>
                                    Currently we don't accept any insurance.
                                </p>
                            </div>
                            <h2>How do I get started?</h2>
                            <div class="content">
                                <p>Signup and answer some questions for us to understand your needs
                                    We will match you with the right group that will help your healing journey.
                                </p>
                            </div>
                            <h2>Is the Workit Health program confidential?</h2>
                            <div class="content">
                                <p>
                                    Build a custom plan and join our community
                                </p>
                            </div>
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
                    <div class="col-lg-12 mt-5">
                        <div class="heading">
                            <h2>Price Plan</h2>
                            <span>
                            We’re in this for the long haul. We want to continue building and improving on ChapterUp for years to come, and subscription pricing makes that possible.                        </span>
                        </div>
                        <div class="col-lg-12">
                            <div class="plans" style="margin-top: 5px">
                                <div class="row justify-content-center">
                                    @foreach ($packages as $package)
                                        <div class="col-md-4 align-self-center">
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
                                                        <li><p><i class="fa-regular fa-circle-check"
                                                                  style="color:#57b35b;"></i>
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
                                                <div class="tab-btn mt-3 text-center mx-auto mx-2 text-wrap"><a
                                                        href="{{ url('client') }}">Start your free trial</a></div>
                                                <p class="text-center mt-2 tab_p">“You can cancel anytime. Your credit
                                                    card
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
        </div>
    </section>

    <section>
        <div class="block">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 column mt-5 px-5">
                        <div class="job-single-sec">
                            <div class="job-single-head">
                                <div class="job-head-info p-0">
                                    <h4 style="font-weight: bold; color: #8c52ff">CONTACT NOW</h4>
                                </div>
                            </div><!-- Job Head -->
                            <div class="job-details">
                                <h3 style="font-weight: bold">Email: hello@chapterup.com</h3>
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
                                <ul>
                                    <li style="font-size: 14px;">Lifeline – 13 11 14</li>
                                    <li style="font-size: 14px;">Kids Helpline – 1800 55 1800</li>
                                    <li style="font-size: 14px;">Emergency – 000</li>
                                </ul>
                            </div>
                        </div>
                        <div class="float-left">
                            <a href="{{ route('client.register') }}">
                                <button type="submit" style="background: #8c52ff !important; border-radius: 3px;">Join a
                                    group
                                </button>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 column">
                        <div class="contact-textinfo">
                            <img src="img/img_f.webp" alt="">
                            {{--                        <h3>JobHunt Office</h3>--}}
                            {{--                        <ul>--}}
                            {{--                            <li><i class="la la-map-marker"></i><span>Jobify Inc. 555 Madison Avenue, Suite F-2 Manhattan, New York 10282 </span></li>--}}
                            {{--                            <li><i class="la la-phone"></i><span>Call Us : 0934 343 343</span></li>--}}
                            {{--                            <li><i class="la la-fax"></i><span>Fax : 0934 343 343</span></li>--}}
                            {{--                            <li><i class="la la-envelope-o"></i><span>Email : info@jobhunt.com</span></li>--}}
                            {{--                        </ul>--}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>












    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
        (function () {
            var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/63207cc937898912e968e35d/1gcreetd5';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <!--End of Tawk.to Script-->
@endsection

