@extends('client.layouts.master')
@section('title')
    Join Group - {{ config('app.name') }}
@endsection

@section('content')
    {{--    <section>--}}
    {{--        <div class="block double-gap-top double-gap-bottom">--}}
    {{--            <div style=" background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), url(img/psychology.jpg) no-repeat; background-size: 100% 100%" class="parallax scrolly-invisible layer"></div><!-- PARALLAX BACKGROUND IMAGE -->--}}
    {{--            <div class="container">--}}
    {{--                <div class="row">--}}
    {{--                    <div class="col-lg-12">--}}
    {{--                        <div class="simple-text-block ">--}}
    {{--                            <h3>JOIN AN ONLINE CHAPTERUP GROUP</h3>--}}
    {{--                        </div>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </section>--}}

    <section>
        <div class="block double-gap-top double-gap-bottom">
            <div style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url(img/psychology.jpg) repeat scroll 60%  transparent; background-position: top;"
                 class="parallax scrolly-invisible layer "></div><!-- PARALLAX BACKGROUND IMAGE -->
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="form-location-sec">
                            <h3>JOIN AN ONLINE CHAPTERUP GROUP</h3>
                            {{--                        <form>--}}
                            {{--                            <div class="field-lct">--}}
                            {{--                                <input type="text" placeholder="Search Keywords" />--}}
                            {{--                            </div>--}}
                            {{--                            <div class="field-lct sl">--}}
                            {{--                                <input type="text" placeholder="Location" />--}}
                            {{--                                <i class="la la-location-arrow"></i>--}}
                            {{--                            </div>--}}
                            {{--                            <button type="submit"><i class="la la-search"></i></button>--}}
                            {{--                            <a href="#" title="">+ Advance Search</a>--}}
                            {{--                        </form>--}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section>
        <div class="block double-gap-top double-gap-bottom">
            <div style=" background: #8c52ff; background-size: cover" class="parallax scrolly-invisible layer"></div>
            <!-- PARALLAX BACKGROUND IMAGE -->
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="simple-text-block">
                        <span class="text-center mt-md-3 ">
                            Life happens and things sometimes don’t go according to plan. Relationship breakdowns,
                            unemployment as well as social isolation can all impact our mental wellbeing. This can result in despair, shame, guilt and a range of emotions.
                        </span>
                            <span class="text-center mt-md-3 ">
                            This is exactly when you need a support network to lean on to get you through these tough times. Know that these moments won’t last forever and better days are ahead!
                        </span>
                            <span class="text-center mt-md-3 ">
                            We wanted to build a safe and supportive space to discuss mental wellbeing in a small online group setting and speak to people with lived experiences. We share our journey, learn coping skills, and support each other through life’s challenges.
                        </span>
                            <span class="text-center mt-md-3 ">
                            Join us today and let’s begin your healing your healing journey towards your next chapter.
                        </span>
                            <span class="text-center mt-md-3 ">
                            Together,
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
                            <h2>Join a Group</h2>
                            <span>________</span>
                        </div><!-- Heading -->
                        <div class="blog-sec">
                            <div class="row">
                                @foreach ($groups as $group )
                                <div class="col-lg-3">
                                    <div class="my-blog">
                                        <div class="blog-thumb">
                                            <a href="#" title=""><img src={{ URL::asset($group->photo) }} alt="photo"/></a>
                                        </div>
                                        <div class="blog-details text-justify px-3">
                                            <h3><a href="#" title="">{{$group->title}}</a></h3>
                                            <p>{{$group->description}}</p>
                                            <a href="{{ route('client.register') }}" title="" style="font-weight: bold; color: #8c52ff">JOIN<i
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
            <div style="background: #8c52ff;" class="parallax scrolly-invisible layer"></div>
            <!-- PARALLAX BACKGROUND IMAGE -->
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="simple-text-block">
                            <h3>Don't see a group you like?</h3>
                            <span>We are building new groups at the moment. Let us know exactly what type of support you need and we will include you in the right group.</span>
                            <a href="{{ route('client.register') }}" title=""
                               style="background: #ffffff; color: #0c0c0c; border: none; border-radius: 25px;">Book a
                                Free Consultation</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
